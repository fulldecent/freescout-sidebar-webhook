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
        $menu = self::view('customer_menu');

        self::assertMatchesRegularExpression('/<li [^>]*class="col3-hidden"/', $menu);
        self::assertStringContainsString('data-toggle="collapse" href=".collapse-swh"', $menu);
        self::assertStringContainsString('class="swh-menu-title"', $menu);
    }

    public function testMobileHeaderHasATitleBeforeTheWebhookAnswers(): void
    {
        self::assertMatchesRegularExpression('/<strong id="swh-title-mobile">[^<]+<\/strong>/', self::view('sidebar'));
    }
}
