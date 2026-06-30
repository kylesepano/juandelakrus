<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Enemy;
use App\Models\Item;
use App\Models\Location;
use App\Models\Quest;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private array $models = [
        'items' => Item::class,
        'quests' => Quest::class,
        'enemies' => Enemy::class,
        'skills' => Skill::class,
        'locations' => Location::class,
    ];

    public function index(string $type): mixed
    {
        return GameResource::collection($this->model($type)::paginate(25));
    }

    public function store(Request $request, string $type): GameResource
    {
        /** @var class-string<Model> $class */
        $class = $this->model($type);
        return new GameResource($class::create($request->all()));
    }

    public function update(Request $request, string $type, int $id): GameResource
    {
        $row = $this->model($type)::findOrFail($id);
        $row->update($request->all());
        return new GameResource($row);
    }

    public function destroy(string $type, int $id): array
    {
        $this->model($type)::findOrFail($id)->delete();
        return ['deleted' => true];
    }

    private function model(string $type): string
    {
        abort_unless(isset($this->models[$type]), 404);
        return $this->models[$type];
    }
}
