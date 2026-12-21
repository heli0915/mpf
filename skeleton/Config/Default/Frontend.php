<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认前端资源配置（默认使用 Public/assets 下的本地文件，可通过 .env 或配置覆盖为 CDN）
 */
class Frontend
{
    public function __construct(mixed $app = null)
    {
        $this->siteName = (string)Env::get('SITE_NAME', $this->siteName);
        $this->lang = (string)Env::get('APP_LANG', $this->lang);
        $this->css = (string)Env::get('FRONTEND_CSS', $this->css);
        $this->htmx = (string)Env::get('FRONTEND_HTMX', $this->htmx);
        $this->alpine = (string)Env::get('FRONTEND_ALPINE', $this->alpine);
    }

    /** 站点名称 */
    public string $siteName = 'MPF App';
    /** 页面语言 */
    public string $lang = 'zh-CN';
    /** 样式文件地址 */
    public string $css = '/assets/app.css';
    /** htmx 脚本地址（默认本地文件，可配置为 CDN URL） */
    public string $htmx = '/assets/vendor/htmx.min.js';
    /** Alpine.js 脚本地址（默认本地文件，可配置为 CDN URL） */
    public string $alpine = '/assets/vendor/alpine.min.js';
}
