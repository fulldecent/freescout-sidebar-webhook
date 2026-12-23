---
name: screenshot
description: Recapture the README conversation screenshots for Sidebar Webhook. Use when the FreeScout UI changed, sidebar-with-title.png or sidebar-without-title.png looks stale, or the user asks to refresh the module screenshots.
---

# Refresh the README screenshots

Replace `sidebar-with-title.png` and `sidebar-without-title.png` with captures of the current FreeScout conversation page.

## Viewport

Use CSS pixels, 100% zoom, device scale factor 1:

- width 1156
- height 870

The previous README images were about that size. Their navbar was about 50 px tall and the conversation subject glyphs were about 20 px tall, so those files were 1x captures of a window near 1156×870, not a 2x retina dump and not a downscaled 1920-wide shot. Keep the same CSS viewport so type stays the same size relative to the frame. The new FreeScout chrome can change navbar height; do not rescale the image to fake the old chrome.

## What the page must show

A signed-in conversation with:

- mailbox name and folder list on the left
- subject `Testing` and a short thread
- the customer column on the right
- the Sidebar Webhook panel loaded

Demo panel HTML:

```html
<html>
  <head>
    <title>Test panel</title>
  </head>
  <body>
    <strong>It worked</strong>
    <div><img src="KITTEN_URL" width="200" alt="kittens"></div>
  </body>
</html>
```

Take `sidebar-with-title.png` with that title. For `sidebar-without-title.png`, reload the conversation after the webhook returns the same body and no `<title>`. A refresh keeps an existing heading, so a second shot on the same page can still show `Test panel`. If you stay on the page, clear `#swh-title` and `#swh-title-mobile`, then add `hide` to the title `.panel-heading`.

A real webhook is optional. Point the mailbox Sidebar Webhook URL at any local server that accepts the module POST and returns that HTML. If the panel shows an error, wait until the request finishes, then in the browser:

1. Hide `#swh-loader`.
2. Put the demo HTML in `#swh-content` and remove `hide` from `#swh-content`.
3. For the titled shot, set `#swh-title` and `#swh-title-mobile` to `Test panel` and remove `hide` from the title `.panel-heading`.
4. For the untitled shot, leave the heading hidden.

## Capture

1. Open the conversation at 1156×870 and wait until the kitten image has loaded.
2. Save the viewport, not a full-page scroll, over the two README files.
3. Confirm each file is 1156×870 and that the with-title shot shows `Test panel`.
4. Reload the conversation before the untitled shot, and confirm `Test panel` is gone.

Crop only if the browser chrome leaked into the file. Do not change the CSS viewport to match an old pixel crop.
