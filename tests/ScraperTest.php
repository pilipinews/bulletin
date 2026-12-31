<?php

namespace Pilipinews\Website\Bulletin;

use Pilipinews\Website\Bulletin\Fixture\Scraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ScraperTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Bulletin\Fixture\Scraper
     */
    protected $self;

    /**
     * Initializes the scraper instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Scraper;
    }

    /**
     * Tests ScraperInterface::scrape.
     *
     * @return void
     */
    public function test_passed_if_article_is_scraped()
    {
        $actual = $this->self->scrape('https://mb.com.ph/2020/01/01/hello-world/')->getPost();

        $this->assertTrue(strpos($actual, 'HELLO WORLD') !== false);

        $this->assertTrue(strpos($actual, 'Lorem ipsum dolor sit amet.') !== false);
    }
}
