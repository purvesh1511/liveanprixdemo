<?php

namespace App\Services\Blog;

use App\Models\BlogPost;
use App\Repositories\Blog\BlogRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BlogService implements BlogServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['title', 'slug', 'author', 'excerpt'];

    protected const DATATABLE_SORTABLE = ['title', 'author', 'is_published', 'published_at', 'views', 'created_at'];

    public function __construct(
        protected BlogRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getForDataTable(DataTableRequest $request): array
    {
        $result = DataTableQuery::apply(
            query: $this->repository->newQuery(),
            request: $request,
            searchable: self::DATATABLE_SEARCHABLE,
            sortable: self::DATATABLE_SORTABLE,
            defaultOrderBy: 'created_at',
            defaultDirection: 'desc',
        );

        $result['models']->loadMissing('category');

        return $result;
    }

    public function getPublished(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getPublished($perPage);
    }

    public function getBySlug(string $slug): ?BlogPost
    {
        return $this->repository->getBySlug($slug);
    }

    public function getById(int $id): ?BlogPost
    {
        return $this->repository->find($id);
    }

    public function create(array $data): BlogPost
    {
        return DB::transaction(function () use ($data) {
            $data = $this->handleImageUpload($data);

            return $this->repository->create($data);
        });
    }

    public function update(BlogPost $post, array $data): BlogPost
    {
        return DB::transaction(function () use ($post, $data) {
            if (($data['featured_image'] ?? null) instanceof UploadedFile) {
                $this->deleteImage($post);
                $data = $this->handleImageUpload($data);
            } else {
                unset($data['featured_image']);
            }

            return $this->repository->update($post, $data);
        });
    }

    public function delete(BlogPost $post): bool
    {
        return DB::transaction(function () use ($post) {
            $this->deleteImage($post);

            return $this->repository->delete($post);
        });
    }

    protected function handleImageUpload(array $data): array
    {
        if (($data['featured_image'] ?? null) instanceof UploadedFile) {
            $data['featured_image'] = $data['featured_image']->store('blog', 'public');
        } else {
            unset($data['featured_image']);
        }

        return $data;
    }

    protected function deleteImage(BlogPost $post): void
    {
        if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
            Storage::disk('public')->delete($post->featured_image);
        }
    }
}
