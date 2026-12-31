<?php

namespace Pilipinews\Website\Bulletin;

use Pilipinews\Website\Bulletin\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Bulletin\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * Tests CrawlerInterface::crawl.
     *
     * @return void
     */
    public function test_passed_if_links_are_crawled()
    {
        $expect = array(
            '/news/metro/2',
            '/news/national/1',
            '/news/metro/2',
            '/news/national/1',
        );

        $actual = $this->self->crawl();

        $this->assertEquals($expect, $actual);
    }
}
