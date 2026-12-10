@props(['url'])
{{-- PRISMS email header: logo mark + name, gold accent line. Table layout for email clients. --}}
<tr>
<td class="header" style="padding: 28px 0 20px;">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
<table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
<tr>
<td style="vertical-align: middle; padding-right: 10px;">
{{-- Inline (CID) image attached by AppServiceProvider on MessageSending, so the logo shows without loading the website. --}}
<img src="cid:{{ \App\Providers\AppServiceProvider::MAIL_LOGO_CID }}" width="33" height="40" alt="PRISMS" style="display: block; border: 0; height: 40px; width: 33px;">
</td>
<td style="vertical-align: middle; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; color: #183090;">
PRISMS
</td>
</tr>
<tr>
<td colspan="2" style="padding-top: 8px;">
<div style="height: 3px; border-radius: 3px; background: #f3b641; line-height: 3px; font-size: 0;">&nbsp;</div>
</td>
</tr>
</table>
</a>
</td>
</tr>
