<?php

namespace SakibAliMalik\Blog\Console;

use Illuminate\Console\Command;
use SakibAliMalik\Blog\Enums\PostStatusEnum;
use SakibAliMalik\Blog\Models\Post;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Publish scheduled blog posts whose publish date has passed';

    public function handle(): int
    {
        $posts = Post::where('status', PostStatusEnum::SCHEDULED)
            ->where('published_at', '<=', now())
            ->get();

        $posts->each->update(['status' => PostStatusEnum::PUBLISHED]);

        $this->info("Published {$posts->count()} scheduled post(s).");

        return self::SUCCESS;
    }
}
