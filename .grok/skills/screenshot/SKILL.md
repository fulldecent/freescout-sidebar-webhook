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

Take `sidebar-with-title.png` with that title. Take `sidebar-without-title.png` from the same page after the webhook returns the same body and no `<title>`.

A real webhook is optional. Point the mailbox Sidebar Webhook URL at any local server that accepts the module POST and returns that HTML. If the panel shows an error, load the conversation, then set `#swh-content` in the browser to the demo HTML and show `#swh-title` when the shot needs a title.

## Capture

1. Open the conversation at 1156×870 and wait until the kitten image has loaded.
2. Save the viewport, not a full-page scroll, over the two README files.
3. Confirm each file is 1156×870 and that the with-title shot shows `Test panel`.

Crop only if the browser chrome leaked into the file. Do not change the CSS viewport to match an old pixel crop.
