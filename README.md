# Orange County Handy — Site Admin Guide

This guide is for the **site owner / content manager / staff**, and is also written so an **AI assistant** can use it as the source of truth when helping with this theme.

It explains **where** to change content and settings, **how** form alerts work (email, Telegram, WhatsApp, SMS), and **which admin path** to open for each task.

> Follow the WordPress admin sidebar. Menu names below match English admin.

### Important — read before any change

> **Before any change or update** (content structure, settings, plugins, theme/WordPress updates, custom code, or anything beyond routine text edits), **please consult your site developer**. This guide helps you operate the site; it does not replace professional review when something could affect security, speed, or stability.

> **Installing any plugin has trade-offs.** Every plugin can:
> - slow the site or increase server load  
> - conflict with the theme or other plugins  
> - add security risk if abandoned or poorly maintained  
> - break forms, email, checkout, or admin after updates  
> - add extra dashboards, tracking, or unwanted admin notices  
>
> Only install plugins you truly need, keep them updated, remove unused ones, and **ask your developer before installing or replacing anything** (including SMTP, SEO, security, or “performance” plugins).

**Golden rule:** almost all site-wide contact / alert settings live under  
**Appearance → Customize → Site Information → Contact Info** → edit → **Publish**.

---

## Languages

1. [English](#english--admin-guide)
2. [فارسی](#فارسی--راهنمای-مدیر-سایت)

---

# English — Admin Guide

## Table of contents

0. [Important — consult developer & plugin risks](#important--read-before-any-change)
1. [Quick start](#1-quick-start)
2. [Site information (Customize)](#2-site-information-customize)
3. [Menus](#3-menus)
4. [Main pages](#4-main-pages)
5. [Services](#5-services)
6. [Blog (Posts)](#6-blog-posts)
7. [Reviews](#7-reviews)
8. [FAQ](#8-faq)
9. [Forms & notifications (Email, Telegram, WhatsApp, SMS)](#9-forms--notifications-email-telegram-whatsapp-sms)
10. [Media & images](#10-media--images)
11. [Common tasks checklist](#11-common-tasks-checklist)
12. [Typical URLs](#12-typical-urls)

---

## 1. Quick start

| Task | Admin path |
|------|------------|
| Homepage | **Pages** → page with template **Home** (usually `/home`) + set as Homepage in **Settings → Reading** |
| Blog archive | Page with slug `blogs` + set as Posts page in **Settings → Reading** |
| Main logo | **Appearance → Customize → Site Identity** |
| Phone / display email / social / form alerts | **Appearance → Customize → Site Information** |
| Change who gets form emails | **Customize → Site Information → Contact Info → Forms Recipient 1 / 2 / 3** → Publish |
| Menus | **Appearance → Menus** |
| Privacy / Terms (plain pages) | **Pages** → edit page (no special Template needed; theme `page.php`) |

**Required plugin:** Advanced Custom Fields (ACF) must be active so page and service fields appear.

**SMTP on production (ask your developer first):** a trusted SMTP plugin (e.g. **FluentSMTP** / WP Mail SMTP) is often needed so form emails reach real inboxes. Installing it still carries the plugin risks listed above — choose one, configure carefully, and avoid stacking multiple mail plugins.

---

## 2. Site information (Customize)

Path: **Appearance → Customize → Site Information**

### 2.1 Social Media

| Field | Used for |
|-------|----------|
| Instagram URL | Full profile URL (footer / contact) |
| WhatsApp URL | Public chat link (footer / contact) — **not** the Cloud API alert settings below |
| X / Facebook / LinkedIn | Footer and contact areas |

### 2.2 Contact Info

Path: **Appearance → Customize → Site Information → Contact Info**

| Field | Used for |
|-------|----------|
| Phone Number | Main phone (header, buttons, footer) |
| Support Phone Number | Support phone (where used in the theme) |
| Email | Display email on the site (not necessarily the form inbox) |
| **Forms Recipient 1** | Primary inbox for Contact & Quote form emails |
| **Forms Recipient 2** | Optional second inbox (skipped if empty) |
| **Forms Recipient 3** | Optional third inbox (skipped if empty) |
| **Telegram Bot Token** | From [@BotFather](https://t.me/BotFather) |
| **Telegram User ID** | Numeric chat ID that receives form alerts |
| Telegram test → **Send test message** | Test without Publish |
| **Twilio Account SID** | Twilio Console → Account Info (`AC…`) |
| **Twilio Auth Token** | Twilio Console → Account Info (keep private) |
| **Twilio From Number** | Your Twilio number, E.164 e.g. `+19495551234` |
| **SMS Recipients** | Cell number(s) for lead SMS; comma-separate for more than one |
| Twilio SMS test → **Send test SMS** | Test without Publish |
| **WhatsApp Access Token** | Meta System User token (`whatsapp_business_messaging`) |
| **WhatsApp Phone Number ID** | Numeric ID from WhatsApp → API Setup (not the display phone) |
| **WhatsApp Recipient** | Owner number in E.164 that receives form alerts |
| **WhatsApp Template Name** | Approved Utility template (e.g. `form_lead_alert`) with 4 body vars |
| **WhatsApp Template Language** | e.g. `en_US` (default) |
| WhatsApp test → **Send WhatsApp test** | Test without Publish |
| Service Areas | e.g. Orange County, CA |
| Work Hours | Business hours |
| Copyright Text | Footer copyright |

**Email fallback:** if all three Forms Recipients are empty → uses **Email**, then WordPress **admin email**.

**Telegram:** both Token and User ID required; user must `/start` the bot once.

**SMS (Twilio):** all four Twilio fields required. Docs: [Twilio Messages API](https://www.twilio.com/docs/sms/api/message-resource).

**WhatsApp Cloud API:** Access Token + Phone Number ID + Recipient required. For production, set an approved template (4 body variables: type, name, contact, summary). Free-form text only works inside Meta’s 24h window.

### 2.3 Other Logos

| Field | Used for |
|-------|----------|
| Mobile Menu Logo | Mobile menu logo |
| Footer Logo | Footer logo |

### 2.4 Reviews / Blog / Services / FAQ archive copy

- **Reviews Archive:** title, subtitle, Thumbtack hires number  
- **Blog Archive:** blog archive title (category/tag pages use the term name)  
- **Services Archive:** hero title, hero text, hero image, services grid title  
- **FAQ Section:** default FAQ title and CTA text (pages can override)

### 2.5 Custom code (optional)

**Appearance → Customize → Custom code settings**  
For analytics scripts in `head` / start of `body` / end of `body`. Use carefully.

---

## 3. Menus

Path: **Appearance → Menus**

| Location | Used for |
|----------|----------|
| Header Menu | Desktop header |
| Mobile Menu | Mobile menu |
| Footer Menu Column 1 | Footer column 1 |
| Footer Menu Column 2 | Footer column 2 |
| Footer Bottom Menu | Footer bottom links (Privacy / Terms, etc.) |

After editing, **Assign** the menu to the correct location and save.

---

## 4. Main pages

Path: **Pages**

Each special page needs the correct **Template** (Page Attributes / Template).

| Page | Template | What you edit |
|------|----------|---------------|
| Home | `Home` | ACF tabs under the page (Hero, Why Choose Us, …) |
| About Us | `About Us` | Intro, Values, Our Story, Gallery |
| Contact Us | `Contact Us` | Form title, subjects, quote box, quick answers |
| Get a Quote | `Get Quote` | Full quote form page |
| Privacy / Terms / other plain pages | *(none — default)* | Title + Editor content. Theme file: `page.php` |

### 4.1 Home — content tabs

| Tab | Content |
|-----|---------|
| **Hero** | Image, title, yellow highlight word, text |
| **Why Choose Us** | Mobile title + 3 features |
| **Services & Reviews** | Titles for services & reviews sliders |
| **About** | Title, text, 3 badges, 3 photos |
| **Fast Quote** | Image, title, note next to the short form |
| **How It Works** | Title + 3 steps (title + text) |
| **FAQ** | Selected FAQs + CTA title/text |

If no FAQs are selected, FAQs with Place `home` are shown.

### 4.2 About Us

| Tab | Content |
|-----|---------|
| **Intro** | Images, accent color, title, body, quote |
| **Values** | Label, title, up to 4 values |
| **Our Story** | Label, title, intro, up to 4 story steps |
| **Gallery** | Title + up to 16 photos |

### 4.3 Contact Us

| Field | Used for |
|-------|----------|
| Form Title / Subtitle | Above the contact form |
| Form Subjects | One subject option per line |
| Quote Box Title / Text | Side “estimate” box |
| Quick Answers Title | Quick answers section title |

### 4.4 Settings → Reading

1. **Your homepage displays:** A static page  
2. **Homepage:** Home page  
3. **Posts page:** Blogs page (`/blogs/`)

---

## 5. Services

Menu: **Services**

- Archive: usually `/service/`  
- Each service: its own URL slug  

### Adding / editing a service

1. **Title** — service name  
2. **Featured Image** — hero image (needed for the image hero layout)  
3. **Order** (Page Attributes) — list order  
4. ACF tabs:

| Tab | Fields |
|-----|--------|
| **General** | Icon (search), hero subtitle, **Two-tone Yellow** switch, **Hero Yellow Split** slider |
| **What We Help With** | Section title + up to 8 cards |
| **About** | Image, title, about text |
| **Recent Projects** | Gallery title + up to 8 photos |
| **FAQ** | Selected FAQs; if empty → Place `services` |

**Two-tone Yellow**

- **On:** yellow + light yellow split (use the slider)  
- **Off:** solid yellow only  

---

## 6. Blog (Posts)

Menu: **Posts**

| Task | Notes |
|------|--------|
| New post | Title + Editor + Featured Image + Category / Tag |
| Extra fields | **FAQs** and **Related Services** (optional) |
| Archive | `/blogs/` — 9 posts per page |
| Article search | Blog archive search (`search-type=post`) |

Archive title: Customize → Blog Archive.

---

## 7. Reviews

Menu: **Reviews**

| Field | Notes |
|-------|--------|
| Title | Internal admin title |
| Editor | Review text |
| Reviewer Name | Display name |
| Rating | 1–5 |

- No single review page; all go to `/review/`  
- `/reviews` redirects to `/review`  
- Archive title/subtitle & Thumbtack number: Customize → Reviews Archive  

---

## 8. FAQ

Menu: **FAQ**

| Part | Used for |
|------|----------|
| Title | Question |
| Editor | Answer |
| **FAQ Category** | Topic grouping |
| **FAQ Place** | Default placement: e.g. `home`, `services` |

| Location | If manual pick is empty |
|----------|-------------------------|
| Home | FAQs with Place `home` |
| Service page | FAQs with Place `services` |
| Blog post / service | You can pick FAQs manually |

---

## 9. Forms & notifications (Email, Telegram, WhatsApp, SMS)

| Form | On the site | In admin |
|------|-------------|----------|
| Contact | Contact Us page | **Contact Form** |
| Full Quote | Get a Quote page | **Quote Requests** |
| Fast Quote | Home short form | **Quote Requests** (Source = Fast Quote) |

### 9.1 After someone submits

1. An admin post is created immediately  
2. The visitor sees **success** right away (not waiting on email/Telegram/WhatsApp/SMS)  
3. Notifications are sent **in the background** a moment later  
4. Channels (each only if configured):  
   - **Email** → every filled Forms Recipient (1–3)  
   - **Telegram** → if Token + User ID set  
   - **WhatsApp** → if Cloud API fields set  
   - **SMS** → if Twilio fields set  
5. Default status is usually **Unread**; if **email** fails → **Unsend**

**Background delivery (brief):** theme tries right after the success response (PHP-FPM when available + background request). If unfinished, WP-Cron retries within ~15 seconds.

### 9.2 How to change who gets form emails

1. **Appearance → Customize → Site Information → Contact Info**  
2. Set **Forms Recipient 1** (and optionally **2** / **3**)  
3. Click **Publish**  
4. Submit a test Contact or Quote and open the item in admin → Status box → **Email notification**  

Empty slots are skipped. Same email in two slots is only used once.  
If mail shows **sent** but the inbox is empty → check spam + FluentSMTP / SMTP logs (SMTP “sent” ≠ guaranteed inbox).

### 9.3 How to set Telegram / WhatsApp / SMS

All under the same **Contact Info** section:

| Channel | Fill these | Test button |
|---------|------------|-------------|
| Telegram | Bot Token + User ID | **Send test message** |
| SMS | Account SID + Auth Token + From + SMS Recipients | **Send test SMS** |
| WhatsApp | Access Token + Phone Number ID + Recipient (+ Template Name/Language for production) | **Send WhatsApp test** |

Do **not** keep old Code Snippets that also send Telegram/SMS — the theme already does this (duplicates).

### 9.4 Statuses

#### Quote Requests

| Status | Meaning |
|--------|---------|
| Unread | New, not opened yet |
| Unsend | Notification email failed |
| Under Review | Being reviewed |
| Reviewed & Coordinated | Coordinated |
| Completed | Done |
| Cancelled | Cancelled |

#### Contact Form

| Status | Meaning |
|--------|---------|
| Unread | New |
| Unsend | Notification email failed |
| Awaiting Response | Waiting on the customer |
| Reviewed & Contacted | Contacted |
| No Answer | No answer |
| Spam | Spam |

Opening an **Unread** item usually moves it to the next working status.

### 9.5 Status box on the edit screen

On each Quote / Contact you can see:

- Manual status dropdown  
- **Email** result (+ recipients)  
- **Telegram** result  
- **WhatsApp** result  
- **SMS (Twilio)** result  

Use the **Reason** line when something failed.

### 9.6 Quote photos

On the full **Get a Quote** form, customers may attach project photos (optional).

| Topic | Detail |
|-------|--------|
| Allowed formats | JPG, PNG, WebP, GIF, plus **HEIC / HEIF** (iPhone) and **AVIF** |
| Limits | Up to 8 files, max 10 MB each |
| Storage | Protected `quotes` uploads folder (not Media Library grid) |
| Email | Preview in HTML + file attachments |
| Telegram | Text first, then photos (JPG/PNG album; other formats as documents) |
| SMS / WhatsApp | Short text summary only (no photo attach) |

### 9.7 Theme option keys (for developers / AI)

| Setting | `get_option` key |
|---------|------------------|
| Forms Recipient 1 / 2 / 3 | `receiver_form_email_one` / `_two` / `_three` |
| Display email | `email_address` |
| Telegram | `telegram_bot_token`, `telegram_user_id` |
| Twilio | `twilio_account_sid`, `twilio_auth_token`, `twilio_from`, `twilio_to` |
| WhatsApp | `whatsapp_access_token`, `whatsapp_phone_number_id`, `whatsapp_to`, `whatsapp_template_name`, `whatsapp_template_language` |

Classes: `FormMail`, `TelegramBot`, `WhatsAppBot`, `TwilioSms` under `includes/classes/`.

---

## 10. Media & images

Menu: **Media**

| Place | Tip |
|-------|-----|
| Service / blog featured image | Good quality, suitable crop |
| About / service galleries | Real project photos |
| Logos | Transparent PNG (or SVG if host allows) |

Compress images before upload when possible.

---

## 11. Common tasks checklist

| I want to… | Go here |
|------------|---------|
| Change phone or display email | **Customize → Site Information → Contact Info** → Publish |
| Change who receives form emails | Same → **Forms Recipient 1 / 2 / 3** → Publish |
| Turn on / test Telegram alerts | Same → Token + User ID → **Send test message** |
| Turn on / test SMS alerts | Same → Twilio fields → **Send test SMS** |
| Turn on / test WhatsApp alerts | Same → WhatsApp Cloud API fields → **Send WhatsApp test** |
| Change Instagram / social links | **Customize → Site Information → Social Media** |
| Edit Privacy / Terms | **Pages** → open page → Editor → Update |
| Add a service | **Services → Add** → Title + image + Order + ACF → Publish |
| Edit homepage | **Pages → Home** → ACF tabs → Update |
| Publish a blog post | **Posts → Add Post** → image + category → Publish |
| Add a review | **Reviews → Add Review** → name + rating + text → Publish |
| Add an FAQ | **FAQ → Add** (+ Place/Category) |
| Follow up a quote | **Quote Requests** → open → Status; if Unsend, read Email reason in Status box |

---

## 12. Typical URLs

| URL | Content |
|-----|---------|
| `/` | Home (after Reading settings) |
| `/about-us/` | About |
| `/contact-us/` | Contact |
| `/get-quote/` | Full quote form |
| `/service/` | Services archive |
| `/service/…` | Single service |
| `/blogs/` | Blog archive |
| `/review/` | Reviews archive |
| `/privacy-policy/` (example) | Plain page via `page.php` |

You can change page slugs under **Pages**; update menus afterward.

---

## Technical support

Theme: **Orange County Handy**  
Developer: [Cyan Dm](https://cyandm.com)

**Always consult your site developer** before updates, new plugins, or structural changes. For day-to-day **content, images, services, blog, FAQ, reviews, and form follow-up**, this guide is enough.

**For AI assistants:** prefer admin paths in this README over inventing new settings screens. Remind the user to consult their developer before installing plugins or making risky changes. Form alert settings are Customizer options (not ACF). Do not tell the user to edit PHP for recipient emails — use Forms Recipient 1–3.

---
---

# فارسی — راهنمای مدیر سایت

این راهنما برای **کارفرما / مدیر محتوا / کارمند** است و طوری نوشته شده که **هوش مصنوعی** هم با خواندنش بتواند دقیق راهنمایی کند.

هدف: بدانی هر بخش از **کجا** عوض می‌شود، فرم‌ها چطور اعلان می‌فرستند (ایمیل، تلگرام، واتس‌اپ، SMS)، و برای هر کار کدام مسیر ادمین را باز کنی.

> منوی وردپرس را از نوار کناری ادمین دنبال کن. نام‌ها همان ادمین انگلیسی است.

### مهم — قبل از هر تغییر بخوانید

> **برای هر تغییر یا به‌روزرسانی** (ساختار محتوا، تنظیمات، نصب/حذف افزونه، آپدیت وردپرس یا قالب، کد سفارشی، یا هر کار فراتر از ویرایش متن روزمره) **حتماً با توسعه‌دهندهٔ سایت خود مشورت کنید.** این راهنما برای کار کردن با سایت است؛ جایگزین بررسی تخصصی از نظر امنیت، سرعت و پایداری نیست.

> **با نصب هر افزونه معایبی هم همراه است.** هر افزونه می‌تواند:
> - سایت را کند کند یا فشار سرور را بالا ببرد  
> - با قالب یا افزونه‌های دیگر تداخل داشته باشد  
> - اگر رها یا ضعیف نگهداری شود، ریسک امنیتی ایجاد کند  
> - بعد از آپدیت، فرم‌ها، ایمیل، یا پنل ادمین را خراب کند  
> - داشبورد اضافه، ردیابی ناخواسته، یا اعلان‌های مزاحم بیاورد  
>
> فقط افزونه‌ای را نصب کنید که واقعاً لازم است، به‌روز نگه دارید، افزونهٔ بلااستفاده را حذف کنید، و **قبل از نصب یا تعویض هر افزونه** (از جمله SMTP، سئو، امنیت، یا «افزایش سرعت») **از توسعه‌دهنده بپرسید**.

**قانون طلایی:** تقریباً همهٔ تنظیمات تماس و اعلان فرم اینجاست:  
**Appearance → Customize → Site Information → Contact Info** → ویرایش → **Publish**.

## فهرست

0. [مهم — مشورت با توسعه‌دهنده و معایب افزونه](#مهم--قبل-از-هر-تغییر-بخوانید)
1. [شروع سریع](#1-شروع-سریع)
2. [اطلاعات کلی سایت (Customize)](#2-اطلاعات-کلی-سایت-customize)
3. [منوها](#3-منوها)
4. [صفحات اصلی](#4-صفحات-اصلی)
5. [خدمات (Services)](#5-خدمات-services)
6. [بلاگ (Posts)](#6-بلاگ-posts)
7. [نظرات مشتریان (Reviews)](#7-نظرات-مشتریان-reviews)
8. [سؤالات متداول (FAQ)](#8-سؤالات-متداول-faq)
9. [فرم‌ها و اعلان‌ها (ایمیل، تلگرام، واتس‌اپ، SMS)](#9-فرم‌ها-و-اعلان‌ها-ایمیل-تلگرام-واتس‌اپ-sms)
10. [رسانه و تصاویر](#10-رسانه-و-تصاویر)
11. [چک‌لیست کارهای رایج](#11-چک‌لیست-کارهای-رایج)
12. [نقشهٔ سریع URLها](#12-نقشهٔ-سریع-urlها)

---

## 1. شروع سریع

| کار | مسیر در ادمین |
|-----|----------------|
| صفحهٔ اصلی سایت | **Pages** → صفحه با قالب **Home** (معمولاً `/home`) + در **Settings → Reading** به‌عنوان Homepage |
| آرشیو بلاگ | صفحه با اسلاگ `blogs` + در **Settings → Reading** به‌عنوان Posts page |
| لوگو اصلی سایت | **Appearance → Customize → Site Identity** |
| تلفن / ایمیل نمایشی / شبکه‌ها / اعلان فرم | **Appearance → Customize → Site Information** |
| تغییر گیرندهٔ ایمیل فرم | **Customize → Contact Info → Forms Recipient 1 / 2 / 3** → Publish |
| منوها | **Appearance → Menus** |
| Privacy / Terms (صفحهٔ ساده) | **Pages** → ویرایش صفحه (بدون Template خاص؛ فایل تم `page.php`) |

**افزونهٔ لازم:** Advanced Custom Fields (ACF) باید فعال باشد.  
**SMTP روی سرور واقعی (اول با توسعه‌دهنده هماهنگ کنید):** معمولاً یک افزونهٔ معتبر SMTP (مثل **FluentSMTP**) لازم است تا ایمیل فرم به اینباکس برسد. نصب آن هم شامل معایب بالا می‌شود — یکی کافی است؛ چند افزونهٔ ایمیل روی هم نگذارید.

---

## 2. اطلاعات کلی سایت (Customize)

مسیر: **Appearance → Customize → Site Information**

### 2.1 Social Media

| فیلد | کاربرد |
|------|--------|
| Instagram URL | آدرس کامل پروفایل |
| WhatsApp URL | لینک عمومی چت در فوتر/تماس — **غیر از** تنظیمات Cloud API پایین |
| X / Facebook / LinkedIn | فوتر و بخش‌های تماس |

### 2.2 Contact Info

مسیر: **Appearance → Customize → Site Information → Contact Info**

| فیلد | کاربرد |
|------|--------|
| Phone Number | شماره اصلی |
| Support Phone Number | پشتیبانی |
| Email | ایمیل نمایشی سایت |
| **Forms Recipient 1** | اینباکس اصلی ایمیل فرم‌ها |
| **Forms Recipient 2** | اینباکس دوم (اختیاری؛ خالی = رد می‌شود) |
| **Forms Recipient 3** | اینباکس سوم (اختیاری) |
| **Telegram Bot Token** | از [@BotFather](https://t.me/BotFather) |
| **Telegram User ID** | چت‌آیدی عددی گیرنده |
| Telegram test | پیام آزمایشی (بدون Publish) |
| **Twilio Account SID** | کنسول Twilio (`AC…`) |
| **Twilio Auth Token** | توکن خصوصی Twilio |
| **Twilio From Number** | شماره Twilio به صورت E.164 مثلاً `+19495551234` |
| **SMS Recipients** | شماره موبایل گیرندهٔ SMS؛ چندتایی با کاما |
| Twilio SMS test | SMS آزمایشی |
| **WhatsApp Access Token** | توکن Meta با دسترسی messaging |
| **WhatsApp Phone Number ID** | شناسهٔ عددی API Setup (نه شمارهٔ نمایشی) |
| **WhatsApp Recipient** | شمارهٔ کارفرما برای اعلان، E.164 |
| **WhatsApp Template Name** | قالب Utility تأییدشده با ۴ متغیر بدنه |
| **WhatsApp Template Language** | مثلاً `en_US` |
| WhatsApp test | تست واتس‌اپ |
| Service Areas / Work Hours / Copyright | محدوده، ساعت کاری، کپی‌رایت |

**Fallback ایمیل:** اگر هر سه Recipient خالی باشند → **Email** → بعد ایمیل ادمین وردپرس.  
**تلگرام:** هر دو فیلد + یک‌بار `/start` روی ربات.  
**SMS:** هر چهار فیلد Twilio لازم است.  
**واتس‌اپ:** برای سایت واقعی قالب تأییدشده لازم است.

### 2.3 Other Logos

| فیلد | کاربرد |
|------|--------|
| Mobile Menu Logo | لوگوی منوی موبایل |
| Footer Logo | لوگوی فوتر |

### 2.4 آرشیوها (Reviews / Blog / Services / FAQ)

- **Reviews Archive:** عنوان، زیرعنوان، عدد Thumbtack  
- **Blog Archive:** عنوان آرشیو بلاگ  
- **Services Archive:** هیرو + عنوان گرید  
- **FAQ Section:** عنوان و CTA پیش‌فرض  

### 2.5 کدهای سفارشی (اختیاری)

**Appearance → Customize → تنظیمات کدهای سفارشی** — برای آنالیتیکس و اسکریپت‌ها؛ با دقت استفاده کن.

---

## 3. منوها

مسیر: **Appearance → Menus**

| محل منو | کاربرد |
|---------|--------|
| Header Menu | منوی دسکتاپ |
| Mobile Menu | منوی موبایل |
| Footer Menu Column 1 / 2 | ستون‌های فوتر |
| Footer Bottom Menu | لینک‌های پایین فوتر |

بعد از ویرایش، منو را به محل درست **Assign** کن.

---

## 4. صفحات اصلی

مسیر: **Pages** — صفحات ویژه Template دارند؛ صفحات ساده (Privacy/Terms) بدون Template با `page.php` نمایش داده می‌شوند.

| صفحه | Template | چه چیزی را ویرایش می‌کنی؟ |
|------|----------|---------------------------|
| Home | `Home` | تب‌های ACF (Hero، Why Choose Us، …) |
| About Us | `About Us` | Intro، Values، Our Story، Gallery |
| Contact Us | `Contact Us` | فرم، موضوعات، باکس Quote |
| Get a Quote | `Get Quote` | فرم کامل درخواست قیمت |
| Privacy / Terms و صفحات ساده | *(بدون Template)* | عنوان + محتوای ادیتور — فایل تم: `page.php` |

### 4.1 Home

| تب | محتوا |
|----|--------|
| **Hero** | تصویر، عنوان، کلمهٔ هایلایت، متن |
| **Why Choose Us** | عنوان موبایل + ۳ ویژگی |
| **Services & Reviews** | عنوان اسلایدرها |
| **About** | عنوان، متن، ۳ بج، ۳ عکس |
| **Fast Quote** | تصویر، عنوان، یادداشت |
| **How It Works** | ۳ مرحله |
| **FAQ** | انتخاب FAQ + CTA |

اگر FAQ انتخاب نشود، Place = `home` نشان داده می‌شود.

### 4.2 About Us

Intro / Values / Our Story / Gallery (تا ۱۶ عکس).

### 4.3 Contact Us

عنوان فرم، Subjects (هر خط یک گزینه)، باکس Quote، Quick Answers.

### 4.4 Settings → Reading

1. Static page  
2. Homepage = Home  
3. Posts page = Blogs (`/blogs/`)

---

## 5. خدمات (Services)

منو: **Services** — آرشیو `/service/`، هر خدمت صفحهٔ جدا.

1. Title + Featured Image + Order  
2. تب‌های ACF:

| تب | فیلدها |
|----|--------|
| **General** | آیکون، زیرعنوان هیرو، Two-tone Yellow، Hero Yellow Split |
| **What We Help With** | تا ۸ کارت |
| **About** | تصویر، عنوان، متن |
| **Recent Projects** | تا ۸ عکس |
| **FAQ** | انتخاب دستی یا Place `services` |

**Two-tone:** On = دو رنگ + اسلایدر / Off = فقط زرد یکدست.

---

## 6. بلاگ (Posts)

منو: **Posts** — Title، Editor، تصویر شاخص، دسته/برچسب؛ فیلدهای اختیاری FAQs و Related Services. آرشیو: `/blogs/` (۹ تا در صفحه).

---

## 7. نظرات مشتریان (Reviews)

منو: **Reviews** — Title، متن، Reviewer Name، Rating (۱–۵). صفحهٔ تکی ندارد؛ آرشیو `/review/`. عنوان آرشیو از Customize.

---

## 8. سؤالات متداول (FAQ)

منو: **FAQ** — سؤال، پاسخ، Category، Place (`home` / `services` و …). در Home و Service اگر انتخاب دستی خالی باشد از Place استفاده می‌شود.

---

## 9. فرم‌ها و اعلان‌ها (ایمیل، تلگرام، واتس‌اپ، SMS)

| فرم | در سایت | در ادمین |
|-----|---------|----------|
| Contact | Contact Us | **Contact Form** |
| Full Quote | Get a Quote | **Quote Requests** |
| Fast Quote | فرم کوتاه Home | **Quote Requests** |

### بعد از ارسال

1. پست در ادمین ساخته می‌شود  
2. کاربر فوراً **موفقیت** می‌بیند  
3. اعلان‌ها در پس‌زمینه می‌روند (اگر تنظیم شده باشند): ایمیل به Recipientهای پر، تلگرام، واتس‌اپ، SMS  
4. وضعیت پیش‌فرض معمولاً **Unread**؛ اگر **ایمیل** خطا بدهد → **Unsend**

### تغییر گیرندهٔ ایمیل فرم

1. **Appearance → Customize → Site Information → Contact Info**  
2. **Forms Recipient 1** (و در صورت نیاز 2 و 3) را پر کن  
3. **Publish**  
4. یک فرم تست بفرست → در ادمین همان درخواست → باکس Status → **Email notification**

اسلات خالی رد می‌شود. اگر «sent» است ولی اینباکس خالی است → اسپم + لاگ FluentSMTP/SMTP را چک کن.

### تلگرام / واتس‌اپ / SMS

همان بخش Contact Info؛ برای هر کانال فیلدهای مربوط + دکمهٔ تست.  
اسنیپت قدیمی Code Snippets برای تلگرام/SMS را حذف کن تا پیام دوبل نشود.

### وضعیت‌ها و باکس Status

Quote: Unread / Unsend / Under Review / Reviewed & Coordinated / Completed / Cancelled  
Contact: Unread / Unsend / Awaiting Response / Reviewed & Contacted / No Answer / Spam  

باکس Status: نتیجهٔ Email + Telegram + WhatsApp + SMS و دلیل خطا.

### عکس‌های Quote

تا ۸ فایل، هر کدام تا ۱۰MB؛ JPG/PNG/WebP/GIF/HEIC/AVIF. در ایمیل ضمیمه + پیش‌نمایش؛ در تلگرام آلبوم/فایل؛ SMS و واتس‌اپ فقط متن کوتاه.

### کلیدهای option تم (برای توسعه‌دهنده / AI)

| تنظیم | کلید |
|-------|------|
| گیرنده ۱ / ۲ / ۳ | `receiver_form_email_one` / `_two` / `_three` |
| تلگرام | `telegram_bot_token`, `telegram_user_id` |
| Twilio | `twilio_account_sid`, `twilio_auth_token`, `twilio_from`, `twilio_to` |
| واتس‌اپ | `whatsapp_access_token`, `whatsapp_phone_number_id`, `whatsapp_to`, `whatsapp_template_name`, `whatsapp_template_language` |

کلاس‌ها: `FormMail`, `TelegramBot`, `WhatsAppBot`, `TwilioSms` در `includes/classes/`.

---

## 10. رسانه و تصاویر

منو: **Media** — تصاویر شاخص و گالری را با کیفیت مناسب و حجم کمتر آپلود کن. لوگو ترجیحاً PNG شفاف.

---

## 11. چک‌لیست کارهای رایج

| می‌خواهم… | برو به |
|-----------|--------|
| تلفن / ایمیل نمایشی | **Customize → Contact Info** → Publish |
| گیرندهٔ ایمیل فرم | همانجا → **Forms Recipient 1 / 2 / 3** |
| تلگرام / SMS / واتس‌اپ | همانجا → فیلدهای مربوط + دکمه تست |
| لینک اینستاگرام و شبکه‌ها | **Customize → Social Media** |
| Privacy / Terms | **Pages** → ویرایش محتوا |
| خدمت جدید | **Services → Add** → ACF → Publish |
| صفحهٔ اصلی | **Pages → Home** → ACF → Update |
| بلاگ / نظر / FAQ | Posts / Reviews / FAQ → Add |
| پیگیری Quote | **Quote Requests** → Status (+ دلیل Email اگر Unsend) |

---

## 12. نقشهٔ سریع URLها

| آدرس | محتوا |
|------|--------|
| `/` | Home |
| `/about-us/` | درباره ما |
| `/contact-us/` | تماس |
| `/get-quote/` | فرم Quote |
| `/service/` | آرشیو خدمات |
| `/service/…` | یک خدمت |
| `/blogs/` | بلاگ |
| `/review/` | نظرات |
| `/privacy-policy/` (نمونه) | صفحهٔ ساده با `page.php` |

با تغییر اسلاگ در Pages، منوها را هم به‌روز کن.

---

## پشتیبانی فنی

قالب: **Orange County Handy**  
توسعه‌دهنده: [Cyan Dm](https://cyandm.com)

**قبل از آپدیت، نصب افزونه، یا تغییر ساختاری حتماً با توسعه‌دهنده سایت مشورت کنید.** برای کارهای روزمرهٔ **محتوا، تصاویر، خدمات، بلاگ، FAQ، نظرات و پیگیری فرم‌ها** همین راهنما کافی است.

**برای دستیارهای AI:** مسیرهای همین README را بگو؛ قبل از پیشنهاد نصب افزونه یا تغییر پرریسک، کاربر را به مشورت با توسعه‌دهنده ارجاع بده. گیرندهٔ ایمیل فرم را با Forms Recipient 1–3 عوض کن، نه با ویرایش PHP.
