# CSS Classes Analysis for WordPress Theme

## front-page.php

### Layout

| CSS Class           | Usage Location                             | Description                          |
| ------------------- | ------------------------------------------ | ------------------------------------ |
| container           | `<div class="container">`                  | Main content container for sections  |
| hero                | `<section class="hero">`                   | Hero section container               |
| hero-content        | `<div class="hero-content container">`     | Content wrapper within hero section  |
| section             | `<section class="services section">`       | Generic section container            |
| services\_\_grid    | `<div class="services__grid">`             | Grid layout for services cards       |
| caretakers\_\_grid  | `<div class="caretakers__grid">`           | Grid layout for caretakers cards     |
| process\_\_timeline | `<div class="process__timeline">`          | Timeline container for process steps |
| process\_\_steps    | `<div class="process__steps">`             | Container for process steps          |
| why-grid            | `<div class="why-grid">`                   | Grid layout for why it works section |
| t-grid              | `<div class="testimonial-marquee t-grid">` | Grid layout for testimonials         |
| social-grid         | `<div class="social-grid">`                | Grid layout for social media content |
| contact-grid        | `<div class="contact-grid">`               | Grid layout for contact section      |
| f-grid              | `<div class="f-grid">`                     | Form grid layout                     |

### Header

| CSS Class   | Usage Location                    | Description             |
| ----------- | --------------------------------- | ----------------------- |
| page        | `<main class="page page--front">` | Main page container     |
| page--front | `<main class="page page--front">` | Modifier for front page |

### Navigation

| CSS Class | Usage Location            | Description                               |
| --------- | ------------------------- | ----------------------------------------- |
| hero-ctas | `<div class="hero-ctas">` | Container for hero call-to-action buttons |

### Content

| CSS Class                    | Usage Location                                           | Description                         |
| ---------------------------- | -------------------------------------------------------- | ----------------------------------- |
| hero-video                   | `<div class="hero-video">`                               | Video container in hero section     |
| hero-overlay                 | `<div class="hero-overlay"></div>`                       | Overlay for hero video              |
| hero-title                   | `<h1 class="hero-title headline-gradient">`              | Main title in hero section          |
| hero-subtitle                | `<p class="hero-subtitle">`                              | Subtitle in hero section            |
| section-title                | `<h2 class="section-title">`                             | Title for content sections          |
| section-subtitle             | `<p class="section-subtitle">`                           | Subtitle for content sections       |
| services\_\_card             | `<article class="services__card">`                       | Individual service card             |
| services\_\_media            | `<div class="services__media">`                          | Media container in service card     |
| services\_\_video            | `<video class="services__video">`                        | Video element in service card       |
| services\_\_body             | `<div class="services__body">`                           | Body content of service card        |
| services\_\_card-title       | `<h3 class="services__card-title">`                      | Title of service card               |
| services\_\_desc             | `<p class="services__desc">`                             | Description in service card         |
| services\_\_cta              | `<a class="services__cta">`                              | Call-to-action link in service card |
| caretakers\_\_card           | `<article class="caretakers__card">`                     | Individual caretaker card           |
| caretakers\_\_head           | `<header class="caretakers__head">`                      | Header of caretaker card            |
| caretakers\_\_avatar         | `<div class="caretakers__avatar">`                       | Avatar container in caretaker card  |
| caretakers\_\_id             | `<div class="caretakers__id">`                           | Identity section in caretaker card  |
| caretakers\_\_name           | `<h3 class="caretakers__name">`                          | Name of caretaker                   |
| caretakers\_\_role           | `<span class="caretakers__role">`                        | Role of caretaker                   |
| caretakers\_\_body           | `<div class="caretakers__body">`                         | Body content of caretaker card      |
| caretakers\_\_stats          | `<ul class="caretakers__stats">`                         | Statistics list in caretaker card   |
| caretakers\_\_bio            | `<p class="caretakers__bio">`                            | Bio description in caretaker card   |
| caretakers\_\_chips          | `<ul class="caretakers__chips">`                         | Chips/tags list in caretaker card   |
| caretakers\_\_rating         | `<div class="caretakers__rating">`                       | Rating display in caretaker card    |
| caretakers\_\_quote          | `<p class="caretakers__quote">`                          | Quote in caretaker card             |
| caretakers\_\_cta            | `<a class="caretakers__cta">`                            | Call-to-action in caretaker card    |
| process\_\_progress          | `<div class="process__progress">`                        | Progress bar container              |
| process\_\_bar               | `<div class="process__bar">`                             | Progress bar element                |
| process\_\_step              | `<article class="process__step">`                        | Individual process step             |
| process\_\_icon              | `<div class="process__icon">`                            | Icon container in process step      |
| process\_\_icon-circle       | `<div class="process__icon-circle">`                     | Circular icon in process step       |
| process\_\_num               | `<div class="process__num">`                             | Number indicator in process step    |
| process\_\_title             | `<h3 class="process__title">`                            | Title of process step               |
| process\_\_desc              | `<p class="process__desc">`                              | Description of process step         |
| why-card                     | `<article class="why-card">`                             | Individual card in why section      |
| why-icon                     | `<div class="why-icon">`                                 | Icon in why card                    |
| faq-item                     | `<details class="faq-item">`                             | FAQ item container                  |
| faq-body                     | `<div class="faq-body">`                                 | Body content of FAQ item            |
| trust-strip                  | `<section class="trust-strip section">`                  | Trust strip section                 |
| trust-row                    | `<div class="container trust-row">`                      | Row layout for trust section        |
| home-testimonials            | `<section class="home-testimonials">`                    | Testimonials section                |
| rating-row                   | `<div class="rating-row">`                               | Rating display row                  |
| rating-badge                 | `<div class="rating-badge">`                             | Badge for rating display            |
| g-star                       | `<span class="g-star">`                                  | Star icon for rating                |
| divider                      | `<span class="divider">`                                 | Divider element                     |
| source-badge                 | `<div class="source-badge">`                             | Source badge for reviews            |
| muted                        | `<span class="muted">`                                   | Muted text style                    |
| testimonial-marquee          | `<div class="testimonial-marquee t-grid">`               | Marquee container for testimonials  |
| testimonial-marquee\_\_track | `<div class="testimonial-marquee__track">`               | Track for testimonial marquee       |
| testimonial-marquee\_\_group | `<div class="testimonial-marquee__group">`               | Group of testimonials               |
| t-card                       | `<article class="t-card">`                               | Individual testimonial card         |
| t-head                       | `<header class="t-head">`                                | Header of testimonial card          |
| t-avatar                     | `<img class="t-avatar">`                                 | Avatar in testimonial card          |
| t-author                     | `<div class="t-author">`                                 | Author information in testimonial   |
| name                         | `<strong class="name">`                                  | Name in testimonial                 |
| meta                         | `<span class="meta">`                                    | Meta information in testimonial     |
| stars                        | `<span class="stars">`                                   | Stars rating in testimonial         |
| verified                     | `<span class="verified">`                                | Verified badge in testimonial       |
| t-body                       | `<p class="t-body">`                                     | Body content of testimonial         |
| t-foot                       | `<footer class="t-foot">`                                | Footer of testimonial card          |
| s-card                       | `<figure class="s-card">`                                | Social media card                   |
| video-wrapper                | `<div class="video-wrapper">`                            | Wrapper for social videos           |
| s-video                      | `<video class="s-video">`                                | Social media video                  |
| c-card                       | `<article class="c-card">`                               | Contact card                        |
| c-benefits                   | `<article class="c-card c-benefits">`                    | Benefits card in contact section    |
| c-info                       | `<article class="c-card c-info">`                        | Info card in contact section        |
| c-form                       | `<form class="c-card c-form">`                           | Form card in contact section        |
| c-title                      | `<h3 class="c-title">`                                   | Title in contact card               |
| c-list                       | `<ul class="c-list">`                                    | List in contact card                |
| c-rows                       | `<div class="c-rows">`                                   | Rows container in contact card      |
| c-row                        | `<a class="c-row">`                                      | Individual row in contact card      |
| c-pill                       | `<div class="c-pill">`                                   | Pill element in contact card        |
| g-dot                        | `<span class="g-dot">`                                   | Dot element in contact pill         |
| map-card                     | `<div class="map-card">`                                 | Map card container                  |
| f-field                      | `<label class="f-field">`                                | Form field container                |
| f-span2                      | `<label class="f-field f-span2">`                        | Span 2 columns form field           |
| f-consent                    | `<div class="f-consent">`                                | Consent checkbox container          |
| f-submit                     | `<button class="btn btn--primary shine f-submit">`       | Submit button                       |
| f-note                       | `<p class="f-note">`                                     | Note in form                        |
| cta-final                    | `<section class="section section--cta-final cta-final">` | Final CTA section                   |
| cta-final\_\_row             | `<div class="cta-final__row">`                           | Row in final CTA                    |
| cta-final\_\_copy            | `<div class="cta-final__copy">`                          | Copy in final CTA                   |
| cta-final\_\_actions         | `<div class="cta-final__actions">`                       | Actions in final CTA                |
| hiring                       | `<section class="section section--hiring hiring">`       | Hiring section                      |
| hiring\_\_row                | `<div class="container hiring__row">`                    | Row in hiring section               |
| hiring\_\_title              | `<h3 class="hiring__title">`                             | Title in hiring section             |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No footer classes found |

### Components

| CSS Class        | Usage Location                                     | Description                |
| ---------------- | -------------------------------------------------- | -------------------------- |
| btn              | `<a class="btn animated-button btn--gold">`        | Generic button class       |
| btn--gold        | `<a class="btn animated-button btn--gold">`        | Gold variant button        |
| btn--ghost       | `<a class="btn btn--ghost">`                       | Ghost variant button       |
| btn--primary     | `<button class="btn btn--primary shine f-submit">` | Primary button variant     |
| btn--cream       | `<a class="btn animated-button btn--cream">`       | Cream variant button       |
| btn--ghost-cream | `<a class="btn animated-button btn--ghost-cream">` | Ghost cream variant button |
| animated-button  | `<a class="btn animated-button btn--gold">`        | Animated button effect     |
| shine            | `<button class="btn btn--primary shine f-submit">` | Shine effect on button     |
| wave             | `<div class="wave wave--bottom">`                  | Wave decorative element    |
| wave--bottom     | `<div class="wave wave--bottom">`                  | Bottom positioned wave     |
| wave--top        | `<div class="wave wave--top wave--flip">`          | Top positioned wave        |
| wave--flip       | `<div class="wave wave--top wave--flip">`          | Flipped wave element       |

### Utilities

| CSS Class         | Usage Location                              | Description                    |
| ----------------- | ------------------------------------------- | ------------------------------ |
| headline-gradient | `<h1 class="hero-title headline-gradient">` | Gradient effect on headline    |
| accent            | `<span class="accent">No Other</span>`      | Accent text styling            |
| active            | `<li class="step is-active">`               | Active state for step elements |
| is-active         | `<li class="step is-active">`               | Active state indicator         |
| sr-only           | `<span class="sr-only">Toggle menu</span>`  | Screen reader only content     |

### WordPress Specific

| CSS Class    | Usage Location | Description                         |
| ------------ | -------------- | ----------------------------------- |
| (None found) | -              | No WordPress specific classes found |

## page-our-services.php

### Layout

| CSS Class           | Usage Location                                                                              | Description                  |
| ------------------- | ------------------------------------------------------------------------------------------- | ---------------------------- |
| container           | `<div class="container hero__content">`                                                     | Main content container       |
| hero                | `<section class="hero theme-cream">`                                                        | Hero section                 |
| animated-gradient   | `<div class="animated-gradient">`                                                           | Animated gradient background |
| section             | `<section class="section section--services">`                                               | Generic section container    |
| section--services   | `<section class="section section--services">`                                               | Services section modifier    |
| aurora-bg           | `<section class="section section--services aurora-bg">`                                     | Aurora background effect     |
| aurora-bg--services | `<section class="section section--services aurora-bg aurora-bg--services">`                 | Services aurora background   |
| aurora-bg--paws     | `<section class="section section--services aurora-bg aurora-bg--services aurora-bg--paws">` | Paws aurora background       |
| why-caps            | `<ul class="why-caps">`                                                                     | Capabilities list container  |
| why-cap             | `<li class="why-cap">`                                                                      | Individual capability item   |
| pkg-grid            | `<div class="pkg-grid">`                                                                    | Package grid layout          |
| pkg-card            | `<article class="pkg-card">`                                                                | Package card container       |
| stepper--h          | `<ol class="stepper stepper--h">`                                                           | Horizontal stepper layout    |
| step                | `<li class="step is-active">`                                                               | Individual step in stepper   |
| coverage-list-wrap  | `<div class="coverage-list-wrap">`                                                          | Wrapper for coverage list    |
| coverage-list       | `<ul class="coverage-list">`                                                                | Coverage area list           |
| coverage-map        | `<div class="coverage-map">`                                                                | Coverage map container       |
| map-placeholder     | `<div class="map-placeholder">`                                                             | Map placeholder container    |
| rev-grid            | `<div class="rev-grid">`                                                                    | Reviews grid layout          |
| rev-card            | `<article class="rev-card">`                                                                | Review card                  |
| faq                 | `<div class="faq">`                                                                         | FAQ container                |
| cta-strip           | `<div class="cta-strip">`                                                                   | CTA strip container          |

### Header

| CSS Class          | Usage Location                           | Description                |
| ------------------ | ---------------------------------------- | -------------------------- |
| page               | `<main class="page page--our-services">` | Main page container        |
| page--our-services | `<main class="page page--our-services">` | Modifier for services page |
| hero\_\_content    | `<div class="container hero__content">`  | Hero content container     |
| hero\_\_title      | `<h1 class="hero__title">`               | Hero title                 |
| hero\_\_subtitle   | `<p class="hero__subtitle">`             | Hero subtitle              |

### Navigation

| CSS Class    | Usage Location | Description                 |
| ------------ | -------------- | --------------------------- |
| (None found) | -              | No navigation classes found |

### Content

| CSS Class          | Usage Location                       | Description                  |
| ------------------ | ------------------------------------ | ---------------------------- |
| theme-cream        | `<section class="hero theme-cream">` | Cream theme for hero         |
| section-title      | `<h2 class="section-title">`         | Section title                |
| label-badge        | `<div class="label-badge">`          | Label badge for package card |
| card-body          | `<div class="card-body">`            | Body of card                 |
| starts-at          | `<p class="starts-at">`              | Starts at text               |
| pkg-metric         | `<p class="pkg-metric">`             | Package metric display       |
| pkg-cta            | `<a class="pkg-cta">`                | Package call-to-action       |
| step-dot           | `<span class="step-dot">`            | Step dot indicator           |
| step-name          | `<span class="step-name">`           | Step name                    |
| h5                 | `<h3 class="h5">`                    | H5 heading style             |
| availability-badge | `<span class="availability-badge">`  | Availability badge           |
| rev-avatar         | `<img class="rev-avatar">`           | Review avatar                |
| rev-name           | `<div class="rev-name">`             | Reviewer name                |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No footer classes found |

### Components

| CSS Class        | Usage Location                                      | Description                |
| ---------------- | --------------------------------------------------- | -------------------------- |
| btn              | `<a class="btn animated-button btn--ghost-cream">`  | Generic button class       |
| btn--primary     | `<a class="btn animated-button btn--primary">`      | Primary button variant     |
| btn--ghost       | `<a class="btn btn--ghost">`                        | Ghost button variant       |
| btn--ghost-cream | `<a class="btn animated-button btn--ghost-cream">`  | Ghost cream button variant |
| btn--sm          | `<a class="btn animated-button btn--gold btn--sm">` | Small button size          |
| animated-button  | `<a class="btn animated-button btn--ghost-cream">`  | Animated button effect     |
| fa               | `<i class="fa fa-comments-o">`                      | Font Awesome icon          |
| fa-comments-o    | `<i class="fa fa-comments-o">`                      | Comments icon              |

### Utilities

| CSS Class | Usage Location                   | Description                |
| --------- | -------------------------------- | -------------------------- |
| is-active | `<li class="step is-active">`    | Active state indicator     |
| reveal    | `<div class="container reveal">` | Reveal animation container |

### WordPress Specific

| CSS Class    | Usage Location | Description                         |
| ------------ | -------------- | ----------------------------------- |
| (None found) | -              | No WordPress specific classes found |

## header.php

### Layout

| CSS Class                    | Usage Location                                       | Description                |
| ---------------------------- | ---------------------------------------------------- | -------------------------- |
| site-header                  | `<header class="site-header">`                       | Main site header container |
| site-header\_\_utility       | `<div class="site-header__utility">`                 | Utility section in header  |
| site-header\_\_utility-inner | `<div class="container site-header__utility-inner">` | Inner utility container    |
| site-header\_\_bar           | `<div class="site-header__bar">`                     | Bar section in header      |
| site-header\_\_bar-inner     | `<div class="container site-header__bar-inner">`     | Inner bar container        |
| site-header\_\_mobile        | `<div class="site-header__mobile">`                  | Mobile menu container      |
| site-header\_\_mobile-close  | `<button class="site-header__mobile-close">`         | Mobile menu close button   |

### Header

| CSS Class             | Usage Location                 | Description                            |
| --------------------- | ------------------------------ | -------------------------------------- |
| site-header--scrolled | `<header class="site-header">` | Scrolled state modifier (added via JS) |

### Navigation

| CSS Class              | Usage Location                                | Description                   |
| ---------------------- | --------------------------------------------- | ----------------------------- |
| site-header\_\_contact | `<div class="site-header__contact">`          | Contact information in header |
| site-header\_\_badge   | `<img class="site-header__badge shine-logo">` | Badge/logo in header          |
| site-header\_\_social  | `<div class="site-header__social">`           | Social links in header        |
| site-nav               | `<nav class="site-nav">`                      | Main navigation container     |
| site-nav\_\_item       | `<a class="site-nav__item">`                  | Navigation item               |
| site-nav--mobile       | `<nav class="site-nav site-nav--mobile">`     | Mobile navigation variant     |
| site-header\_\_cta     | `<div class="site-header__cta">`              | Call-to-action in header      |
| site-header\_\_brand   | `<a class="site-header__brand">`              | Brand/logo link               |
| site-header\_\_logo    | `<img class="site-header__logo">`             | Logo image                    |
| site-header\_\_toggle  | `<button class="site-header__toggle">`        | Mobile menu toggle button     |

### Content

| CSS Class     | Usage Location                                | Description              |
| ------------- | --------------------------------------------- | ------------------------ |
| shine-logo    | `<img class="site-header__badge shine-logo">` | Shine effect on logo     |
| fas           | `<i class="fas fa-paw">`                      | Font Awesome solid icon  |
| fa-paw        | `<i class="fas fa-paw">`                      | Paw icon                 |
| fab           | `<i class="fab fa-instagram">`                | Font Awesome brands icon |
| fa-instagram  | `<i class="fab fa-instagram">`                | Instagram icon           |
| fa-facebook-f | `<i class="fab fa-facebook-f">`               | Facebook icon            |
| fa-tiktok     | `<i class="fab fa-tiktok">`                   | TikTok icon              |
| fa-bars       | `<i class="fas fa-bars">`                     | Menu bars icon           |
| fa-times      | `<i class="fas fa-times">`                    | Close/X icon             |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No footer classes found |

### Components

| CSS Class       | Usage Location                                      | Description            |
| --------------- | --------------------------------------------------- | ---------------------- |
| btn             | `<a class="btn animated-button btn--gold btn--sm">` | Generic button class   |
| btn--gold       | `<a class="btn animated-button btn--gold btn--sm">` | Gold button variant    |
| btn--sm         | `<a class="btn animated-button btn--gold btn--sm">` | Small button size      |
| animated-button | `<a class="btn animated-button btn--gold btn--sm">` | Animated button effect |

### Utilities

| CSS Class   | Usage Location                                          | Description                             |
| ----------- | ------------------------------------------------------- | --------------------------------------- |
| sr-only     | `<span class="sr-only">Toggle menu</span>`              | Screen reader only content              |
| no-js       | `document.documentElement.classList.remove('no-js')`    | No JavaScript class (removed via JS)    |
| js          | `document.documentElement.classList.add('js')`          | JavaScript enabled class (added via JS) |
| motion-okay | `document.documentElement.classList.add('motion-okay')` | Motion okay class (added via JS)        |

### WordPress Specific

| CSS Class    | Usage Location | Description                         |
| ------------ | -------------- | ----------------------------------- |
| (None found) | -              | No WordPress specific classes found |

## footer.php

### Layout

| CSS Class            | Usage Location                                 | Description                 |
| -------------------- | ---------------------------------------------- | --------------------------- |
| site-footer          | `<footer class="site-footer">`                 | Main site footer container  |
| site-footer\_\_cols  | `<div class="site-footer__cols">`              | Columns container in footer |
| footer-col           | `<div class="footer-col footer-col--brand">`   | Footer column               |
| footer-col--brand    | `<div class="footer-col footer-col--brand">`   | Brand column variant        |
| footer-col--contact  | `<div class="footer-col footer-col--contact">` | Contact column variant      |
| footer-nav           | `<nav class="footer-nav">`                     | Footer navigation container |
| site-footer\_\_legal | `<div class="site-footer__legal">`             | Legal section in footer     |
| site-footer\_\_links | `<div class="site-footer__links">`             | Links container in footer   |

### Header

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No header classes found |

### Navigation

| CSS Class           | Usage Location                    | Description                       |
| ------------------- | --------------------------------- | --------------------------------- |
| footer-col\_\_title | `<h4 class="footer-col__title">`  | Footer column title               |
| footer-col\_\_link  | `<a class="footer-col__link">`    | Link in footer column             |
| footer-col\_\_meta  | `<span class="footer-col__meta">` | Meta information in footer column |
| footer-nav\_\_title | `<h4 class="footer-nav__title">`  | Footer navigation title           |
| footer-nav\_\_item  | `<a class="footer-nav__item">`    | Footer navigation item            |

### Content

| CSS Class                 | Usage Location                                   | Description            |
| ------------------------- | ------------------------------------------------ | ---------------------- |
| site-footer\_\_brand-logo | `<a class="site-footer__brand-logo shine-logo">` | Brand logo in footer   |
| site-footer\_\_tagline    | `<p class="site-footer__tagline">`               | Tagline in footer      |
| site-footer\_\_social     | `<div class="site-footer__social">`              | Social links in footer |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class                   | Usage Location | Description |
| --------------------------- | -------------- | ----------- |
| (Already covered in Layout) | -              | -           |

### Components

| CSS Class       | Usage Location                                   | Description            |
| --------------- | ------------------------------------------------ | ---------------------- |
| btn             | `<a class="btn animated-button btn--gold">`      | Generic button class   |
| btn--gold       | `<a class="btn animated-button btn--gold">`      | Gold button variant    |
| animated-button | `<a class="btn animated-button btn--gold">`      | Animated button effect |
| shine-logo      | `<a class="site-footer__brand-logo shine-logo">` | Shine effect on logo   |

### Utilities

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No utility classes found |

### WordPress Specific

| CSS Class    | Usage Location | Description                         |
| ------------ | -------------- | ----------------------------------- |
| (None found) | -              | No WordPress specific classes found |

## page-caretakers.php

### Layout

| CSS Class              | Usage Location                                           | Description                    |
| ---------------------- | -------------------------------------------------------- | ------------------------------ |
| container              | `<div class="container">`                                | Main content container         |
| page                   | `<main class="page page--caretakers">`                   | Main page container            |
| page--caretakers       | `<main class="page page--caretakers">`                   | Caretakers page modifier       |
| section                | `<section class="section aurora-bg">`                    | Generic section container      |
| svc-bento              | `<div class="svc-bento svc-bento--team">`                | Service bento grid container   |
| svc-bento--team        | `<div class="svc-bento svc-bento--team">`                | Team bento grid variant        |
| svc-bento\_\_grid      | `<div class="svc-bento__grid">`                          | Grid container for bento cards |
| svc-bento\_\_card      | `<article class="svc-bento__card">`                      | Individual bento card          |
| svc-bento\_\_card--1x1 | `<article class="svc-bento__card svc-bento__card--1x1">` | 1x1 card size variant          |
| section-title          | `<h1 class="section-title">`                             | Section title                  |

### Header

| CSS Class         | Usage Location | Description |
| ----------------- | -------------- | ----------- |
| (Already covered) | -              | -           |

### Navigation

| CSS Class    | Usage Location | Description                 |
| ------------ | -------------- | --------------------------- |
| (None found) | -              | No navigation classes found |

### Content

| CSS Class                   | Usage Location                                              | Description                   |
| --------------------------- | ----------------------------------------------------------- | ----------------------------- |
| svc-bento\_\_media          | `<div class="svc-bento__media svc-bento__media--avatar">`   | Media container in bento card |
| svc-bento\_\_media--avatar  | `<div class="svc-bento__media svc-bento__media--avatar">`   | Avatar media variant          |
| svc-bento\_\_eyebrow        | `<div class="svc-bento__eyebrow">`                          | Eyebrow section in bento card |
| svc-bento\_\_pill           | `<span class="svc-bento__pill">`                            | Pill element in bento card    |
| svc-bento\_\_icon           | `<i class="svc-bento__icon">`                               | Icon in bento card            |
| svc-bento\_\_pill-text      | `<span class="svc-bento__pill-text">`                       | Text in pill element          |
| svc-bento\_\_title          | `<h3 class="svc-bento__title">`                             | Title in bento card           |
| svc-bento\_\_dek            | `<p class="svc-bento__dek">`                                | Description in bento card     |
| svc-bento\_\_bullets        | `<ul class="svc-bento__bullets svc-bento__bullets--tight">` | Bullets list in bento card    |
| svc-bento\_\_bullets--tight | `<ul class="svc-bento__bullets svc-bento__bullets--tight">` | Tight spacing bullets variant |
| svc-bento\_\_details        | `<details class="svc-bento__details">`                      | Details element in bento card |
| svc-bento\_\_cta            | `<a class="svc-bento__cta">`                                | Call-to-action in bento card  |
| aurora-bg                   | `<section class="section aurora-bg">`                       | Aurora background effect      |
| aurora-bg--team             | `<section class="section aurora-bg aurora-bg--team">`       | Team aurora background        |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No footer classes found |

### Components

| CSS Class    | Usage Location | Description                |
| ------------ | -------------- | -------------------------- |
| (None found) | -              | No component classes found |

### Utilities

| CSS Class     | Usage Location                                                    | Description                |
| ------------- | ----------------------------------------------------------------- | -------------------------- |
| data-fallback | `<div class="container" data-fallback>`                           | Fallback content container |
| data-card-id  | `<article class="svc-bento__card" data-card-id="rachael-lauren">` | Card identifier            |

### WordPress Specific

| CSS Class    | Usage Location | Description                         |
| ------------ | -------------- | ----------------------------------- |
| (None found) | -              | No WordPress specific classes found |

## page-hero-demo.php

### Layout

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No layout classes found |

### Header

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No header classes found |

### Navigation

| CSS Class    | Usage Location | Description                 |
| ------------ | -------------- | --------------------------- |
| (None found) | -              | No navigation classes found |

### Content

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No content classes found |

### Sidebar

| CSS Class    | Usage Location | Description              |
| ------------ | -------------- | ------------------------ |
| (None found) | -              | No sidebar classes found |

### Footer

| CSS Class    | Usage Location | Description             |
| ------------ | -------------- | ----------------------- |
| (None found) | -              | No footer classes found |

### Components

| CSS Class    | Usage Location | Description                |
| ------------ | -------------- | -------------------------- |
| (None found) | -              | No component classes found |

### Utilities

| CSS Class      | Usage Location                                                          | Description          |
| -------------- | ----------------------------------------------------------------------- | -------------------- |
| data-component | `<div data-component="HeroContainer">`                                  | Component identifier |
| data-props     | `<div data-component="HeroContainer" data-props='{"subtitle": "..."}'>` | Component            |
