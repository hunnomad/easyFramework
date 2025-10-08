<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <title>{$title|default:'Home'} - {$app_name|default:'App'}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  {if isset($header_tpl) && $header_tpl ne ''}{include file=$header_tpl}{else}{include file='Header.tpl'}{/if}

  <main class="container my-4">
    {$content nofilter}
  </main>

  {if isset($footer_tpl) && $footer_tpl ne ''}{include file=$footer_tpl}{else}{include file='Footer.tpl'}{/if}
</body>
</html>
