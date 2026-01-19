<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title}</title>
    
    <link rel="stylesheet" href="/css/main.css">
    
</head>
<body>
    
    {include file="components/header.tpl" title=$title}

    <main>
    
        {if $page eq 'home'}
            {include file="pages/home.tpl"}
        {elseif $page eq 'article'}
            {include file="pages/article.tpl"}
        {elseif $page eq 'category'}
            {include file="pages/category.tpl"}
        {/if}

    </main>

    {include file="components/footer.tpl" footerDateY=$footer.dateY}
    
</body>
</html>
