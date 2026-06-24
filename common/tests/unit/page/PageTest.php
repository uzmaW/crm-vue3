<?php

declare(strict_types=1);

namespace tests\unit\page;

use Codeception\Test\Unit;
use packages\page\src\models\Page;
use packages\page\src\models\PageBlock;
use packages\page\src\models\PageTemplate;

class PageTest extends Unit
{
    public function testPageStatusConstants(): void
    {
        $this->assertEquals( 'draft', Page::STATUS_DRAFT );
        $this->assertEquals( 'published', Page::STATUS_PUBLISHED );
        $this->assertEquals( 'archived', Page::STATUS_ARCHIVED );
    }

    public function testPageIsPublished(): void
    {
        $page = new Page();
        $page->status = Page::STATUS_PUBLISHED;
        $this->assertTrue( $page->isPublished() );

        $page->status = Page::STATUS_DRAFT;
        $this->assertFalse( $page->isPublished() );
    }

    public function testPageValidation(): void
    {
        $page = new Page();
        $this->assertFalse( $page->validate() );
        $this->assertArrayHasKey( 'title', $page->errors );
        $this->assertArrayHasKey( 'slug', $page->errors );
    }

    public function testPageValidationStatus(): void
    {
        $page = new Page();
        $page->status = 'invalid-status';
        $this->assertFalse( $page->validate( ['status'] ) );

        $page->status = Page::STATUS_DRAFT;
        $this->assertTrue( $page->validate( ['status'] ) );
    }

    public function testPageBlockValidation(): void
    {
        $block = new PageBlock();
        $this->assertFalse( $block->validate() );
        $this->assertArrayHasKey( 'name', $block->errors );
        $this->assertArrayHasKey( 'type', $block->errors );
    }

    public function testPageTemplateValidation(): void
    {
        $template = new PageTemplate();
        $this->assertFalse( $template->validate() );
        $this->assertArrayHasKey( 'name', $template->errors );
        $this->assertArrayHasKey( 'content', $template->errors );
    }
}
