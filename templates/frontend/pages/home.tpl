<div class="container">

    {foreach $categoriesWithArticles as $category}
        <div class="container-category">

            <div class="row">
                <div class="col">
                    <h2 class="m0">{$category.category.name}</h2>
                </div>
                <div class="col">
                    <p class="m0 text-right"><a href="/category/{$category.category.id}">View All</a></p>
                </div>
            </div>

            <div class="row row-left">
            
                {foreach $category.articles as $article}
                    <div class="col-3">
                        <p class="text-center"><img src="/uploads/{$article.image_path}" class="w-100 max-w-100 border-r8"/></p>
                        <div class="p0-20">
                            <h3>{$article.title}</h3>
                            <p>{$article.created_at|date_format:"%b %e, %Y"}</p>
                            <p>{$article.description}</p>
                            <p>{$article.short_content}</p>
                            <p>
                                <a href="/article/{$article.id}">Continue Reading</a>
                            </p>
                        </div>
                    </div>
                {/foreach}

            </div>

        </div>
    {/foreach}

</div>