# Changelog

## [3.9.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.8.0...v3.9.0) (2026-12-23)


### Features

* Add php 8.6 ([e75650c](https://github.com/fulldecent/freescout-sidebar-webhook/commit/e75650ceea35ab6e155edc1aa212e76c91e9b2cc))
* Add php 8.6 ([b4db81e](https://github.com/fulldecent/freescout-sidebar-webhook/commit/b4db81e99290aee6f4cbca9066ea3d0fec8933b8))


### Bug Fixes

* open the sidebar panel from the customer menu on phones ([99783b6](https://github.com/fulldecent/freescout-sidebar-webhook/commit/99783b6cd2b85fa031f8bfc432e52c76b0e5bdad))

## [3.8.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.7.0...v3.8.0) (2026-12-23)


### Features

* send the current agent in the webhook payload ([0107267](https://github.com/fulldecent/freescout-sidebar-webhook/commit/01072671aa3f6eb83bf1b0e5db5a800e7c3e2d99))
* send the current agent in the webhook payload ([d15f6fd](https://github.com/fulldecent/freescout-sidebar-webhook/commit/d15f6fd46a8d102b8cb195507cd7246c26de2b12))

## [3.7.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.6.1...v3.7.0) (2026-11-25)


### Features

* send the page CSP nonce in the webhook payload ([6802ed1](https://github.com/fulldecent/freescout-sidebar-webhook/commit/6802ed101a38ef042e02aa1dc11da8e329c8b8ce))
* send the page CSP nonce in the webhook payload ([e672155](https://github.com/fulldecent/freescout-sidebar-webhook/commit/e67215518d5868ab8ab463f39e03895e6cae133a)), closes [#14](https://github.com/fulldecent/freescout-sidebar-webhook/issues/14)


### Bug Fixes

* apply the page CSP nonce when inserting sidebar HTML ([96c9897](https://github.com/fulldecent/freescout-sidebar-webhook/commit/96c9897edd079142d6b8dd7651ced6ce73703ad0))
* keep script attributes and run sidebar scripts in order ([84c42e7](https://github.com/fulldecent/freescout-sidebar-webhook/commit/84c42e78ac5093b16e6ec4faac995b926bf2167f))
* keep sidebar scripts in place and drop stale loads ([116d1ca](https://github.com/fulldecent/freescout-sidebar-webhook/commit/116d1ca13add2cdcc5171ab6914462b02422313f))

## [3.6.1](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.6.0...v3.6.1) (2026-11-25)


### Bug Fixes

* require a signed-in agent to load the sidebar ([6a3540a](https://github.com/fulldecent/freescout-sidebar-webhook/commit/6a3540ab0f76c10a30e8670ef2d6db7bf60c08ab)), reported by Lars Jansen @ LJPc

## [3.6.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.5.0...v3.6.0) (2026-11-16)


### Features

* show a module image on the FreeScout modules screen ([0ccc3ed](https://github.com/fulldecent/freescout-sidebar-webhook/commit/0ccc3ed61101f0cd6c829b75d03255dba4c9d359))
* show a module image on the FreeScout modules screen ([538e21c](https://github.com/fulldecent/freescout-sidebar-webhook/commit/538e21cd394734d27d08548cdb78f0430a85589f))

## [3.5.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.4.0...v3.5.0) (2026-11-11)


### Features

* time out an unreachable sidebar webhook ([4a4fade](https://github.com/fulldecent/freescout-sidebar-webhook/commit/4a4fadee98b5e5c4355bbd00f60299644570e69c)) by Paul Hegenberg
* ignore sidebar refresh while a load is in flight ([5153519](https://github.com/fulldecent/freescout-sidebar-webhook/commit/5153519d8e58a808074d39a7cf9b8f8ed42c09f3))

## [3.4.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/v3.3.0...v3.4.0) (2026-11-11)


### Features

* match native FreeScout sidebar panel styling ([3ae7b0d](https://github.com/fulldecent/freescout-sidebar-webhook/commit/3ae7b0d9ad096a3fa6490a526bfec1cb825fdf0a)) by Christian Foellmann
* keep the sidebar title visible on refresh ([e5ae81a](https://github.com/fulldecent/freescout-sidebar-webhook/commit/e5ae81a488e8e89cd97da2e649bbfaceb5a6a863)), closes [#18](https://github.com/fulldecent/freescout-sidebar-webhook/issues/18)

## [3.3.0](https://github.com/fulldecent/freescout-sidebar-webhook/compare/3.2.2...v3.3.0) (2026-11-10)


### Features

* adopt the PHP package template and test on PHP 8.4 and 8.5 ([79c6450](https://github.com/fulldecent/freescout-sidebar-webhook/commit/79c645023c26c918835ee6aff8081ee468de1092))


### Bug Fixes

* pack an existing release tag from its own commit ([fc14022](https://github.com/fulldecent/freescout-sidebar-webhook/commit/fc14022edebe789d8ccb6395ab7c8863c6bf60ba))
* refuse a release tag that is not this workflow commit ([f290b5f](https://github.com/fulldecent/freescout-sidebar-webhook/commit/f290b5f9e7a7547f5aa9c734301cc36379ca278b))
* run the release build when propose is skipped ([e1caaa0](https://github.com/fulldecent/freescout-sidebar-webhook/commit/e1caaa051d9145500cc5670cfa1ef6b20219ff11))
