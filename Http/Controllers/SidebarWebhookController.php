<?php

namespace Modules\SidebarWebhook\Http\Controllers;

use App\Conversation;
use App\Mailbox;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\SidebarWebhook\WebhookPayload;

class SidebarWebhookController extends Controller
{
    /**
     * Edit ratings.
     * @return Response
     */
    public function mailboxSettings($id)
    {
        $mailbox = Mailbox::findOrFail($id);

        return view('sidebarwebhook::mailbox_settings', [
            'settings' => [
                'sidebarwebhook.url' => \Option::get('sidebarwebhook.url')[(string)$id] ?? '',
                'sidebarwebhook.secret' => \Option::get('sidebarwebhook.secret')[(string)$id] ?? '',
                'sidebarwebhook.menu_label' => \Option::get('sidebarwebhook.menu_label')[(string)$id] ?? '',
            ],
            'mailbox' => $mailbox
        ]);
    }

    public function mailboxSettingsSave($id, Request $request)
    {
        $mailbox = Mailbox::findOrFail($id);

        $settings = $request->settings ?: [];

        $urls = \Option::get('sidebarwebhook.url') ?: [];
        $secrets = \Option::get('sidebarwebhook.secret') ?: [];
        $menuLabels = \Option::get('sidebarwebhook.menu_label') ?: [];

        $urls[(string)$id] = $settings['sidebarwebhook.url'] ?? '';
        $secrets[(string)$id] = $settings['sidebarwebhook.secret'] ?? '';
        $menuLabels[(string)$id] = mb_substr(trim((string)($settings['sidebarwebhook.menu_label'] ?? '')), 0, 100);

        \Option::set('sidebarwebhook.url', $urls);
        \Option::set('sidebarwebhook.secret', $secrets);
        \Option::set('sidebarwebhook.menu_label', $menuLabels);

        \Session::flash('flash_success_floating', __('Settings updated'));

        return redirect()->route('mailboxes.sidebarwebhook', ['id' => $id]);
    }

    /**
     * Ajax controller.
     */
    public function ajax(Request $request)
    {
        $response = [
            'status' => 'error',
            'msg'    => '', // this is error message
        ];

        switch ($request->action) {

            case 'loadSidebar':
                // mailbox_id and customer_id are required.
                if (!$request->mailbox_id || !$request->conversation_id) {
                    $response['msg'] = 'Missing required parameters';
                    break;
                }

                try {
                    $mailbox = Mailbox::findOrFail($request->mailbox_id);
                    $conversation = Conversation::findOrFail($request->conversation_id);
                } catch (\Exception $e) {
                    $response['msg'] = 'Invalid mailbox or customer';
                    break;
                }

                $user = $request->user();
                if (
                    !$user
                    || (int) $conversation->mailbox_id !== (int) $mailbox->id
                    || !$mailbox->userHasAccess($user->id)
                ) {
                    $response['msg'] = 'Invalid mailbox or customer';
                    break;
                }

                $customer = $conversation->customer;

                $url = \Option::get('sidebarwebhook.url')[(string)$mailbox->id] ?? '';
                $secret = \Option::get('sidebarwebhook.secret')[(string)$mailbox->id] ?? '';
                if (!$url) {
                    $response['msg'] = 'Webhook URL is not set';
                    break;
                }

                $payload = WebhookPayload::make(
                    (int) $customer->id,
                    $customer->getMainEmail(),
                    $customer->emails->pluck('email')->toArray(),
                    $customer->getPhones(),
                    $conversation->getSubject(),
                    $conversation->getTypeName(),
                    (int) $conversation->id,
                    (int) $conversation->number,
                    (int) $mailbox->id,
                    empty($secret) ? '' : $secret,
                    // The agent whose browser asked for the panel.
                    (int) $user->id,
                    (string) $user->email,
                );

                try {
                    $client = new \GuzzleHttp\Client();
                    $result = $client->post($url, [
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'Accept' => 'text/html',
                        ],
                        'body' => json_encode($payload),
                        'connect_timeout' => 5,
                        'timeout' => 10,
                    ]);
                    $response['html'] = $result->getBody()->getContents();
                    $response['status'] = 'success';
                } catch (\Exception $e) {
                    $response['msg'] = 'Webhook error: ' . $e->getMessage();
                    break;
                }

                break;

            default:
                $response['msg'] = 'Unknown action';
                break;
        }

        if ($response['status'] == 'error' && empty($response['msg'])) {
            $response['msg'] = 'Unknown error occured';
        }

        return \Response::json($response);
    }
}
