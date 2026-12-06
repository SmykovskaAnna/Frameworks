<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateExhibition
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 255)]
        public string $name,
        #[Assert\NotBlank(normalizer: 'trim')]
        public string $description,
        #[Assert\NotBlank]
        #[Assert\Date]
        public string $startDate,
        #[Assert\NotBlank]
        #[Assert\Date]
        #[Assert\GreaterThanOrEqual(propertyPath: 'startDate')]
        public string $endDate,
    ) {
    }
}
