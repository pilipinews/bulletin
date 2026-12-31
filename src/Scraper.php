<?php

namespace Pilipinews\Website\Bulletin;

use Pilipinews\Common\Article;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends AbstractScraper implements ScraperInterface
{
    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $this->load($link);

        $title = $this->getTitle('h1');

        $body = $this->getBody('.article-full-body');

        $html = $this->toText($body);

        return new Article($title, $html, $link);
    }
}
