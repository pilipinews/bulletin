<?php

namespace Pilipinews\Website\Bulletin;

use Pilipinews\Common\Parser;
use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * @var string[]
     */
    protected $links = array(
        'https://mb.com.ph/category/news/national/',
        'https://mb.com.ph/category/news/metro/',
    );

    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    public function crawl()
    {
        $items = array();

        foreach ($this->links as $link)
        {
            $html = $this->request($link);

            $dom = Parser::newDom($html);

            $class = '.articles-list > .article';

            $news = $dom->filter($class);

            $temp = $news->each(function ($node)
            {
                /** @var \Symfony\Component\DomCrawler\Crawler $node */
                $current = $node->filter('h4.title > a');

                /** @var string $value */
                $value = $current->attr('href');

                return $value;
            });

            $items = array_merge($items, $temp);
        }

        return array_reverse($items);
    }
}
