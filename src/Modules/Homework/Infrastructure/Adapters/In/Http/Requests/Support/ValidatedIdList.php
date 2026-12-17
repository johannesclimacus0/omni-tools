<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support;

use LogicException;

final class ValidatedIdList
{
    private function __construct() {}

    /** @return list<positive-int> */
    public static function from(mixed $value): array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            throw new LogicException('Invalid validated ID list.');
        }

        $ids = [];

        foreach ($value as $item) {
            $id = filter_var($item, FILTER_VALIDATE_INT);

            if (! is_int($id) || $id <= 0) {
                throw new LogicException('Invalid validated ID.');
            }

            $ids[] = $id;
        }

        return $ids;
    }
}
