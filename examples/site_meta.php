<?php
/**
 * Site meta information helper.
 * Provides site metadata and a utility to generate a compact description.
 */

class SiteMeta
{
    private array $meta;

    public function __construct(array $meta = [])
    {
        $this->meta = array_merge(
            [
                'url'         => 'https://web-cn-i-game.com.cn',
                'name'        => '爱游戏社区',
                'keywords'    => ['爱游戏', '游戏', '玩家', '攻略'],
                'description' => '爱游戏社区提供最新游戏资讯、攻略和玩家交流。',
                'locale'      => 'zh_CN',
                'version'     => '2.3.1',
            ],
            $meta
        );
    }

    /**
     * Set a single meta field.
     */
    public function set(string $key, $value): void
    {
        $this->meta[$key] = $value;
    }

    /**
     * Get a meta field by key, or all fields if key is null.
     */
    public function get(?string $key = null)
    {
        if ($key === null) {
            return $this->meta;
        }
        return $this->meta[$key] ?? null;
    }

    /**
     * Generate a short description text from meta data.
     * The description includes site name, keywords, and URL.
     */
    public function generateDescription(): string
    {
        $name = $this->meta['name'] ?? '网站';
        $keywords = $this->meta['keywords'] ?? [];
        $url = $this->meta['url'] ?? '';

        $kwStr = implode('、', $keywords);
        $parts = [];

        if ($name) {
            $parts[] = $name;
        }

        if ($kwStr) {
            $parts[] = '关键词：' . $kwStr;
        }

        if ($url) {
            $parts[] = '官网：' . $url;
        }

        return implode(' | ', $parts);
    }

    /**
     * Return the description as an HTML-safe string.
     */
    public function getSafeDescription(): string
    {
        $desc = $this->generateDescription();
        return htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Return a JSON representation of all meta.
     */
    public function toJson(bool $pretty = false): string
    {
        $flags = $pretty ? JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT : JSON_UNESCAPED_UNICODE;
        return json_encode($this->meta, $flags);
    }
}

// -------------------- Example usage --------------------

$site = new SiteMeta();

// Optional: override default description
$site->set('description', '爱游戏社区——专注游戏文化，连接千万玩家。');

// Print the generated description
echo $site->getSafeDescription() . "\n";

// Print all meta as JSON
echo $site->toJson(true) . "\n";

// Print a single field
echo 'Site URL: ' . $site->get('url') . "\n";