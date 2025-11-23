<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Pronostico;
use Closure;
use GraphQL\Type\Definition\ResolveInfo;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Query;
use Rebing\GraphQL\Support\SelectFields;
use Rebing\GraphQL\Support\Facades\GraphQL;

class PronosticoQuery extends Query
{
    protected $attributes = [
        'name' => 'pronostico',
        'description' => 'Obtener lista de pronosticos'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Pronostico'));
    }

    public function args(): array
    {
        return [];
    }

    public function resolve($root, array $args, $context, ResolveInfo $resolveInfo, Closure $getSelectFields)
    {
        return Pronostico::all();
    }
}
