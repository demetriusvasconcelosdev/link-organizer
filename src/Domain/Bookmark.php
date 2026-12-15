<?php
declare(strict_types=1);

final readonly class Bookmark
{
    private function __construct(public array $fields) {}

    public static function from(array $input): self
    {
        $data=[];
        foreach (explode(' ','title url category') as $key) {
            if (!isset($input[$key]) || !is_scalar($input[$key]) || trim((string)$input[$key])==='') throw new InvalidArgumentException($key);
            $data[$key]=trim((string)$input[$key]);
        }
        if (!filter_var($data['url'],FILTER_VALIDATE_URL) || !in_array(parse_url($data['url'],PHP_URL_SCHEME),['http','https'])) throw new InvalidArgumentException('Invalid data');
        return new self($data);
    }
}
