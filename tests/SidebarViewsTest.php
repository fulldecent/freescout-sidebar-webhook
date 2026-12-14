<?php

declare(strict_types=1);

namespace Modules\SidebarWebhook\Tests;

use PHPUnit\Framework\TestCase;

/**
 * At 1100px and below FreeScout hides a sidebar block's heading, hides its
 * ".collapse.in" body and opens the block from a customer gear menu item
 * that only shows on narrow screens (class col3-hidden).
 */
final class SidebarViewsTest extends TestCase
{
    private static function view(string $name): string
    {
        return (string) file_get_contents(dirname(__DIR__) . '/Resources/views/partials/' . $name . '.blade.php');
    }

    public function testPanelBodyIsACollapsibleSidebarBlock(): void
    {
        $sidebar = self::view('sidebar');

        self::assertStringStartsWith('<div class="conv-sidebar-block">', $sidebar);
        self::assertStringContainsString('class="collapse-swh panel-collapse collapse in"', $sidebar);
    }

    public function testGearMenuItemOpensThePanelOnNarrowScreens(): void
    {
        $items = self::menuItems();

        self::assertCount(2, $items);
        foreach ($items as $item) {
            self::assertStringStartsWith('<li role="presentation" class="col3-hidden">', $item);
            self::assertStringContainsString('data-toggle="collapse" href=".collapse-swh"', $item);
        }
    }

    public function testConfiguredMenuLabelIsEscapedAndKeptOverTheWebhookTitle(): void
    {
        [$configured, $default] = self::menuItems();

        self::assertStringContainsString('{{ $label }}', $configured);
        self::assertStringNotContainsString('swh-menu-title', $configured);
        self::assertStringContainsString('class="swh-menu-title"', $default);
    }

    public function testSettingsFormPostsTheMenuLabelTheControllerSaves(): void
    {
        $form = (string) file_get_contents(dirname(__DIR__) . '/Resources/views/settings.blade.php');
        $controller = (string) file_get_contents(dirname(__DIR__) . '/Http/Controllers/SidebarWebhookController.php');

        self::assertStringContainsString('name="settings[sidebarwebhook.menu_label]"', $form);
        self::assertStringContainsString("\$settings['sidebarwebhook.menu_label']", $controller);
        self::assertStringContainsString("\\Option::set('sidebarwebhook.menu_label'", $controller);
    }

    /**
     * @return list<string>
     */
    private static function menuItems(): array
    {
        preg_match_all('/<li .*<\/li>/', self::view('customer_menu'), $matches);

        return $matches[0];
    }

    public function testMobileHeaderHasATitleBeforeTheWebhookAnswers(): void
    {
        self::assertMatchesRegularExpression('/<strong id="swh-title-mobile">[^<]+<\/strong>/', self::view('sidebar'));
    }
}
