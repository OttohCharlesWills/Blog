<?php

namespace App\Mail;

use App\Models\Blog;
use Illuminate\Mail\Mailable;

class BlogPendingAdminMail extends Mailable
{
    public function __construct(public Blog $blog, public string $action) {}

    public function build()
    {
        $who = e($this->blog->user?->name ?? 'A blogger');
        $title = e($this->blog->title);
        $action = e($this->action);
        $link = e(url('/login'));

        $html = <<<HTML
<div style="margin:0;padding:32px 12px;background:#f4f6f8;font-family:Barlow,Arial,sans-serif;color:#14202b;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
    <tr>
      <td style="background:#14202b;padding:22px 28px;color:#ffffff;font-size:22px;font-weight:700;">
        <span style="color:#f0a30f;">&#9673;</span> Equipment
      </td>
    </tr>
    <tr>
      <td style="padding:30px 28px;">
        <span style="display:inline-block;background:#fef3c7;color:#92400e;border-radius:99px;padding:4px 12px;font-size:13px;font-weight:700;">Awaiting approval</span>
        <h1 style="margin:16px 0 10px;font-size:24px;line-height:1.3;">A post needs your review</h1>
        <p style="margin:0 0 18px;font-size:16px;line-height:1.6;"><strong>{$who}</strong> {$action}.</p>
        <div style="border-left:5px solid #f0a30f;background:#f4f6f8;padding:14px 16px;font-size:18px;font-weight:700;">{$title}</div>
        <p style="margin:26px 0 0;">
          <a href="{$link}" style="display:inline-block;background:#f0a30f;color:#14202b;text-decoration:none;font-weight:700;padding:13px 24px;border-radius:8px;">Log in to review</a>
        </p>
      </td>
    </tr>
    <tr>
      <td style="padding:16px 28px;border-top:1px solid #e2e8f0;color:#64748b;font-size:13px;">
        You're receiving this because you are an admin on Equipment.
      </td>
    </tr>
  </table>
</div>
HTML;

        return $this->subject("Blog awaiting approval: {$this->blog->title}")->html($html);
    }
}