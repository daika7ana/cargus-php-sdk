<?php

declare(strict_types=1);

namespace Daika7ana\Cargus\DTOs\Awb;

final readonly class ParcelCode
{
    public function __construct(
        public string $code,
        public int $type,
        public ?float $weight = null,
        public ?int $length = null,
        public ?int $width = null,
        public ?int $height = null,
        public ?string $parcelContent = null,
        public ?float $netAmount = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['Code'] ?? $data['code'] ?? ''),
            type: (int) ($data['Type'] ?? $data['type'] ?? 0),
            weight: self::floatOrNull($data, 'Weight', 'weight'),
            length: self::intOrNull($data, 'Length', 'length'),
            width: self::intOrNull($data, 'Width', 'width'),
            height: self::intOrNull($data, 'Height', 'height'),
            parcelContent: isset($data['ParcelContent']) ? (string) $data['ParcelContent'] : (isset($data['parcelContent']) ? (string) $data['parcelContent'] : null),
            netAmount: self::floatOrNull($data, 'NetAmount', 'netAmount'),
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function intOrNull(array $data, string $pascal, string $camel): ?int
    {
        $value = self::raw($data, $pascal, $camel);

        return $value === null ? null : (int) $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function floatOrNull(array $data, string $pascal, string $camel): ?float
    {
        $value = self::raw($data, $pascal, $camel);

        return $value === null ? null : (float) $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function raw(array $data, string $pascal, string $camel): mixed
    {
        $value = $data[$pascal] ?? $data[$camel] ?? null;

        return is_string($value) && trim($value) === '' ? null : $value;
    }

    /**
     * @return array<string, int|float|string>
     */
    public function toArray(): array
    {
        $data = [
            'Code' => $this->code,
            'Type' => $this->type,
        ];
        $optionals = [
            'Weight' => $this->weight,
            'Length' => $this->length,
            'Width' => $this->width,
            'Height' => $this->height,
            'ParcelContent' => $this->parcelContent,
            'NetAmount' => $this->netAmount,
        ];

        foreach ($optionals as $key => $value) {
            if ($value !== null) {
                $data[$key] = $value;
            }
        }

        return $data;
    }
}
