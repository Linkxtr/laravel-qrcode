<?php

declare(strict_types=1);

namespace Linkxtr\QrCode\Mergers;

use Imagick;
use ImagickException;
use Linkxtr\QrCode\Contracts\MergerInterface;
use Linkxtr\QrCode\Enums\Format;
use Linkxtr\QrCode\Exceptions\ImageMergeException;

final class ImagickMerger implements MergerInterface
{
    private const int RESIZE_BLUR_FACTOR = 1;

    private Format $format = Format::PNG;

    public function __construct(
        private readonly string $sourceImageContent,
        private readonly string $mergeImageContent,
        private readonly float $percentage = 0.2
    ) {
        if ($this->percentage <= 0 || $this->percentage >= 1) {
            throw ImageMergeException::invalidPercentage();
        }
    }

    public function setFormat(Format $format): self
    {
        if (! in_array($format, [Format::PNG, Format::WEBP], true)) {
            throw ImageMergeException::unsupportedFormat('ImagickMerger only supports "png" or "webp" formats.');
        }

        $this->format = $format;

        return $this;
    }

    public function merge(): string
    {
        $source = new Imagick;
        $merge = new Imagick;

        try {
            $source->readImageBlob($this->sourceImageContent);
            $merge->readImageBlob($this->mergeImageContent);

            $sourceWidth = $source->getImageWidth();
            $sourceHeight = $source->getImageHeight();

            $mergeWidth = $merge->getImageWidth();
            $mergeHeight = $merge->getImageHeight();

            $boxW = $sourceWidth * $this->percentage;
            $boxH = $sourceHeight * $this->percentage;

            $scale = min($boxW / $mergeWidth, $boxH / $mergeHeight);

            $targetLogoWidth = max(1, (int) ($mergeWidth * $scale));
            $targetLogoHeight = max(1, (int) ($mergeHeight * $scale));

            $centerX = (int) (($sourceWidth - $targetLogoWidth) / 2);
            $centerY = (int) (($sourceHeight - $targetLogoHeight) / 2);

            $merge->resizeImage(
                $targetLogoWidth,
                $targetLogoHeight,
                Imagick::FILTER_LANCZOS,
                self::RESIZE_BLUR_FACTOR
            );

            $source->transformImageColorspace(Imagick::COLORSPACE_SRGB);
            // IMGTYPE_TRUECOLORMATTE === IMGTYPE_TRUECOLORALPHA (7), supported across IM6/IM7 and type stubs.
            $source->setImageType(Imagick::IMGTYPE_TRUECOLORMATTE);
            $merge->transformImageColorspace(Imagick::COLORSPACE_SRGB);

            $source->compositeImage($merge, Imagick::COMPOSITE_DEFAULT, $centerX, $centerY);

            // Force 32-bit RGBA for PNG so ImageMagick does not optimize back to grayscale or indexed output.
            $source->setImageFormat($this->format === Format::PNG ? 'png32' : $this->format->value);

            return $source->getImageBlob();
        } catch (ImagickException $imagickException) {
            throw ImageMergeException::imagickException($imagickException);
        }
    }
}
