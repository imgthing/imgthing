<?php

namespace App\Processing\Transform\Option;

use App\Definition\GravityType;
use App\Exception\OptionException;
use App\Frame\Frame;
use App\Processing\Transform\ActionInterface;
use App\Processing\Transform\Context;
use App\Processing\Transform\PrepareInterface;
use Jcupitt\Vips;

use function App\option;

class Text implements PrepareInterface, ActionInterface
{
    protected const string DEFAULT_FONT_FAMILY = 'sans';
    protected const int DEFAULT_FONT_SIZE = 16;

    public bool $enabled {
        get {
            return (bool)$this->blocks;
        }
    }

    /** @var list<TextBlock> */
    protected(set) array $blocks = [];

    /** @var array{int, int, int, int} */
    protected(set) array $indents = [0, 0, 0, 0];

    protected(set) string $fontFamily = self::DEFAULT_FONT_FAMILY;

    protected(set) int $fontSize = self::DEFAULT_FONT_SIZE;

    public function apply(array $args): void
    {
        $text = option('label.text', $args[0] ?? null)->decode();
        $this->blocks[] = $block = new TextBlock($text);

        if (count($args) > 1) {
            $block->gravity->apply(array_slice($args, 1), 'text.');

            if ($block->gravity->type === GravityType::smart) {
                throw new OptionException(
                    sprintf('Invalid text.gravity.type value: %s', $block->gravity->type->value),
                );
            }
        }
    }

    public function applyIndents(array $args): void
    {
        $argsCount = count($args);

        if ($argsCount < 1) {
            throw new OptionException('Too few arguments: text-indents');
        }

        $args = array_slice($args, 0, 4);

        $values = array_map(static fn($i, $arg) => option("text-indents[$i]", $arg)->float(),
            array_keys($args),
            $args);

        $this->indents = match ($argsCount) {
            1 => array_fill(0, 4, $values[0]),
            2 => [$values[0], $values[1], $values[0], $values[1]],
            3 => [$values[0], $values[1], $values[1], $values[2]],
            4 => $values,
        };
    }

    public function prepare(Context $context): void
    {
        $dpr = $context->options->output->dpr;

        if ($dpr === 1) {
            return;
        }

        array_walk($this->indents, static function (float|int &$value) use ($dpr) {
            $value *= $dpr;
        });
    }

    public function __invoke(Context $context): void
    {
        $image = $context->image;

        $dpr = $context->options->output->dpr;
        $targetFrame = $context->targetFrame;
        $indents = $this->indents;

        $maxWidth = $targetFrame->width - $indents[1] - $indents[3];
        $maxHeight = $targetFrame->height - $indents[0] - $indents[2];

        $availableFrame = new Frame($maxWidth, $maxHeight);

        $font = "$this->fontFamily $this->fontSize";

        foreach ($this->blocks as $block) {
            try {
                $text = Vips\Image::text($block->text, [
                    'font' => $font,
                    'width' => $availableFrame->width,
                    'rgba' => true,
                    'dpi' => 96 * $dpr,
                    'wrap' => Vips\TextWrap::WORD_CHAR,
                    'align' => $block->gravity->type->getAlign(),
                ]);
            } catch (\Exception$e) {
                if (str_contains($e->getMessage(), 'invalid markup')) {
                    throw new ArgumentValueException('text', sprintf('invalid markup: %s', $block->text));
                }
            }

            $textFrame = new Frame($text->width, $text->height);

            if (!$textFrame->fits($availableFrame)) {
                $textFrame = $textFrame->cut($availableFrame);
                $text = $text->crop(0, 0, $textFrame->width, $textFrame->height);
            }

            $textPosition = $availableFrame->crop($textFrame, $block->gravity);

            $left = $textPosition->left;
            $top = $textPosition->top;

            $text = $text->embed($left, $top, $availableFrame->width, $availableFrame->height);//->resize($dpr);

            $image = $image->composite2($text, Vips\BlendMode::OVER, [
                'x' => $indents[3],
                'y' => $indents[0],
            ]);
        }

        $context->image = $image;
    }
}
