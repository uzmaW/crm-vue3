<?php

declare(strict_types=1);

namespace packages\page\src\services;

use packages\page\src\models\Page;
use packages\page\src\models\PageBlock;
use packages\page\src\models\PageTemplate;

class PageService
{
    public function findById( int $id ): ?Page
    {
        return Page::findOne( $id );
    }

    public function findBySlug( string $slug, int $tenantId ): ?Page
    {
        return Page::findBySlug( $slug, $tenantId );
    }

    public function create( array $data ): Page
    {
        $page = new Page();
        $page->load( $data, '' );
        $page->save();
        return $page;
    }

    public function update( Page $page, array $data ): bool
    {
        $page->load( $data, '' );
        return $page->save();
    }

    public function delete( Page $page ): bool
    {
        return $page->delete() !== false;
    }

    public function publish( Page $page ): bool
    {
        $page->status = Page::STATUS_PUBLISHED;
        return $page->save();
    }

    public function getPublishedPages( int $tenantId ): array
    {
        return Page::find()
            ->where( ['tenant_id' => $tenantId, 'status' => Page::STATUS_PUBLISHED] )
            ->orderBy( 'title' )
            ->all();
    }

    public function render( Page $page ): string
    {
        $content = $page->content;

        if ( $page->template !== null )
        {
            $content = $page->template->content . "\n" . $content;
        }

        // Process block placeholders: {block:name}
        $content = preg_replace_callback( '/\{block:(\w+)\}/', function ( $matches ) {
            $block = PageBlock::find()
                ->where( ['name' => $matches[1]] )
                ->one();
            return $block?->content ?? '';
        }, $content );

        return $content;
    }

    // --- Template methods ---

    public function createTemplate( array $data ): PageTemplate
    {
        $template = new PageTemplate();
        $template->load( $data, '' );
        $template->save();
        return $template;
    }

    public function getTemplates( int $tenantId ): array
    {
        return PageTemplate::find()
            ->where( ['tenant_id' => $tenantId] )
            ->orderBy( 'name' )
            ->all();
    }

    // --- Block methods ---

    public function createBlock( array $data ): PageBlock
    {
        $block = new PageBlock();
        $block->load( $data, '' );
        $block->save();
        return $block;
    }

    public function getBlocks( int $tenantId ): array
    {
        return PageBlock::find()
            ->where( ['tenant_id' => $tenantId] )
            ->orderBy( 'name' )
            ->all();
    }
}
