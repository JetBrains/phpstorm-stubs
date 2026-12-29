<?php

use JetBrains\PhpStorm\Pure;

/**
 * @link https://php.net/manual/en/class.gmagick.php
 */
class Gmagick
{
    public const COLOR_BLACK = 11;
    public const COLOR_BLUE = 12;
    public const COLOR_CYAN = 13;
    public const COLOR_GREEN = 14;
    public const COLOR_RED = 15;
    public const COLOR_YELLOW = 16;
    public const COLOR_MAGENTA = 17;
    public const COLOR_OPACITY = 18;
    public const COLOR_ALPHA = 19;
    public const COLOR_FUZZ = 20;
    public const GMAGICK_EXTNUM = 1;
    public const COMPOSITE_DEFAULT = 1;
    public const COMPOSITE_UNDEFINED = 0;
    public const COMPOSITE_NO = 23;
    public const COMPOSITE_ADD = 8;
    public const COMPOSITE_ATOP = 4;
    public const COMPOSITE_BUMPMAP = 12;
    public const COMPOSITE_CLEAR = 18;
    public const COMPOSITE_COLORIZE = 28;
    public const COMPOSITE_COPYBLACK = 35;
    public const COMPOSITE_COPYBLUE = 16;
    public const COMPOSITE_COPY = 13;
    public const COMPOSITE_COPYCYAN = 32;
    public const COMPOSITE_COPYGREEN = 15;
    public const COMPOSITE_COPYMAGENTA = 33;
    public const COMPOSITE_COPYOPACITY = 17;
    public const COMPOSITE_COPYRED = 14;
    public const COMPOSITE_COPYYELLOW = 34;
    public const COMPOSITE_DARKEN = 24;
    public const COMPOSITE_DIFFERENCE = 10;
    public const COMPOSITE_DISPLACE = 20;
    public const COMPOSITE_DISSOLVE = 19;
    public const COMPOSITE_HUE = 26;
    public const COMPOSITE_IN = 2;
    public const COMPOSITE_LIGHTEN = 25;
    public const COMPOSITE_LUMINIZE = 29;
    public const COMPOSITE_MINUS = 7;
    public const COMPOSITE_MODULATE = 21;
    public const COMPOSITE_MULTIPLY = 11;
    public const COMPOSITE_OUT = 3;
    public const COMPOSITE_OVER = 1;
    public const COMPOSITE_OVERLAY = 31;
    public const COMPOSITE_PLUS = 6;
    public const COMPOSITE_REPLACE = 13;
    public const COMPOSITE_SATURATE = 27;
    public const COMPOSITE_SCREEN = 30;
    public const COMPOSITE_SUBTRACT = 9;
    public const COMPOSITE_THRESHOLD = 22;
    public const COMPOSITE_XOR = 5;
    public const MONTAGEMODE_FRAME = 1;
    public const MONTAGEMODE_UNFRAME = 2;
    public const MONTAGEMODE_CONCATENATE = 3;
    public const STYLE_NORMAL = 0;
    public const STYLE_ITALIC = 1;
    public const STYLE_OBLIQUE = 2;
    public const STYLE_ANY = 3;
    public const FILTER_UNDEFINED = 0;
    public const FILTER_POINT = 1;
    public const FILTER_BOX = 2;
    public const FILTER_TRIANGLE = 3;
    public const FILTER_HERMITE = 4;
    public const FILTER_HANNING = 5;
    public const FILTER_HAMMING = 6;
    public const FILTER_BLACKMAN = 7;
    public const FILTER_GAUSSIAN = 8;
    public const FILTER_QUADRATIC = 9;
    public const FILTER_CUBIC = 10;
    public const FILTER_CATROM = 11;
    public const FILTER_MITCHELL = 12;
    public const FILTER_LANCZOS = 13;
    public const FILTER_BESSEL = 14;
    public const FILTER_SINC = 15;
    public const IMGTYPE_UNDEFINED = 0;
    public const IMGTYPE_BILEVEL = 1;
    public const IMGTYPE_GRAYSCALE = 2;
    public const IMGTYPE_GRAYSCALEMATTE = 3;
    public const IMGTYPE_PALETTE = 4;
    public const IMGTYPE_PALETTEMATTE = 5;
    public const IMGTYPE_TRUECOLOR = 6;
    public const IMGTYPE_TRUECOLORMATTE = 7;
    public const IMGTYPE_COLORSEPARATION = 8;
    public const IMGTYPE_COLORSEPARATIONMATTE = 9;
    public const IMGTYPE_OPTIMIZE = 10;
    public const RESOLUTION_UNDEFINED = 0;
    public const RESOLUTION_PIXELSPERINCH = 1;
    public const RESOLUTION_PIXELSPERCENTIMETER = 2;
    public const COMPRESSION_UNDEFINED = 0;
    public const COMPRESSION_NO = 1;
    public const COMPRESSION_BZIP = 2;
    public const COMPRESSION_FAX = 3;
    public const COMPRESSION_GROUP4 = 4;
    public const COMPRESSION_JPEG = 5;
    public const COMPRESSION_LOSSLESSJPEG = 6;
    public const COMPRESSION_LZW = 7;
    public const COMPRESSION_RLE = 8;
    public const COMPRESSION_ZIP = 9;
    public const INTERLACE_NONE = 1;
    public const INTERLACE_LINE = 2;
    public const INTERLACE_PLANE = 3;
    public const INTERLACE_PARTITION = 4;
    public const PAINT_POINT = 0;
    public const PAINT_REPLACE = 1;
    public const PAINT_FLOODFILL = 2;
    public const PAINT_FILLTOBORDER = 3;
    public const PAINT_RESET = 4;
    public const GRAVITY_NORTHWEST = 1;
    public const GRAVITY_NORTH = 2;
    public const GRAVITY_NORTHEAST = 3;
    public const GRAVITY_WEST = 4;
    public const GRAVITY_CENTER = 5;
    public const GRAVITY_EAST = 6;
    public const GRAVITY_SOUTHWEST = 7;
    public const GRAVITY_SOUTH = 8;
    public const GRAVITY_SOUTHEAST = 9;
    public const STRETCH_NORMAL = 0;
    public const STRETCH_ULTRACONDENSED = 1;
    public const STRETCH_CONDENSED = 3;
    public const STRETCH_SEMICONDENSED = 4;
    public const STRETCH_SEMIEXPANDED = 5;
    public const STRETCH_EXPANDED = 6;
    public const STRETCH_EXTRAEXPANDED = 7;
    public const STRETCH_ULTRAEXPANDED = 8;
    public const STRETCH_ANY = 9;
    public const ALIGN_UNDEFINED = 0;
    public const ALIGN_LEFT = 1;
    public const ALIGN_CENTER = 2;
    public const ALIGN_RIGHT = 3;
    public const DECORATION_NO = 0;
    public const DECORATION_UNDERLINE = 1;
    public const DECORATION_OVERLINE = 2;
    public const DECORATION_LINETROUGH = 3;
    public const NOISE_UNIFORM = 0;
    public const NOISE_GAUSSIAN = 1;
    public const NOISE_MULTIPLICATIVEGAUSSIAN = 2;
    public const NOISE_IMPULSE = 3;
    public const NOISE_LAPLACIAN = 4;
    public const NOISE_POISSON = 5;
    public const CHANNEL_UNDEFINED = 0;
    public const CHANNEL_RED = 1;
    public const CHANNEL_CYAN = 2;
    public const CHANNEL_GREEN = 3;
    public const CHANNEL_MAGENTA = 4;
    public const CHANNEL_BLUE = 5;
    public const CHANNEL_YELLOW = 6;
    public const CHANNEL_OPACITY = 7;
    public const CHANNEL_MATTE = 9;
    public const CHANNEL_BLACK = 8;
    public const CHANNEL_INDEX = 8;
    public const CHANNEL_ALL = 10;
    public const CHANNEL_DEFAULT = 8;
    public const METRIC_UNDEFINED = 0;
    public const METRIC_MEANABSOLUTEERROR = 1;
    public const METRIC_MEANSQUAREERROR = 2;
    public const METRIC_PEAKABSOLUTEERROR = 3;
    public const METRIC_PEAKSIGNALTONOISERATIO = 4;
    public const METRIC_ROOTMEANSQUAREDERROR = 5;
    public const PIXEL_CHAR = 0;
    public const PIXEL_DOUBLE = 5;
    public const PIXEL_FLOAT = 4;
    public const PIXEL_INTEGER = 2;
    public const PIXEL_LONG = 3;
    public const PIXEL_SHORT = 1;
    public const COLORSPACE_UNDEFINED = 0;
    public const COLORSPACE_RGB = 1;
    public const COLORSPACE_GRAY = 2;
    public const COLORSPACE_TRANSPARENT = 3;
    public const COLORSPACE_OHTA = 4;
    public const COLORSPACE_LAB = 14;
    public const COLORSPACE_XYZ = 5;
    public const COLORSPACE_YCBCR = 17;
    public const COLORSPACE_YCC = 6;
    public const COLORSPACE_YIQ = 7;
    public const COLORSPACE_YPBPR = 8;
    public const COLORSPACE_YUV = 9;
    public const COLORSPACE_CMYK = 10;
    public const COLORSPACE_SRGB = 11;
    public const COLORSPACE_HSL = 12;
    public const COLORSPACE_HWB = 13;
    public const VIRTUALPIXELMETHOD_UNDEFINED = 0;
    public const VIRTUALPIXELMETHOD_CONSTANT = 1;
    public const VIRTUALPIXELMETHOD_EDGE = 2;
    public const VIRTUALPIXELMETHOD_MIRROR = 3;
    public const VIRTUALPIXELMETHOD_TILE = 4;
    public const PREVIEW_UNDEFINED = 0;
    public const PREVIEW_ROTATE = 1;
    public const PREVIEW_SHEAR = 2;
    public const PREVIEW_ROLL = 3;
    public const PREVIEW_HUE = 4;
    public const PREVIEW_SATURATION = 5;
    public const PREVIEW_BRIGHTNESS = 6;
    public const PREVIEW_GAMMA = 7;
    public const PREVIEW_SPIFF = 8;
    public const PREVIEW_DULL = 9;
    public const PREVIEW_GRAYSCALE = 10;
    public const PREVIEW_QUANTIZE = 11;
    public const PREVIEW_DESPECKLE = 12;
    public const PREVIEW_REDUCENOISE = 13;
    public const PREVIEW_ADDNOISE = 14;
    public const PREVIEW_SHARPEN = 15;
    public const PREVIEW_BLUR = 16;
    public const PREVIEW_THRESHOLD = 17;
    public const PREVIEW_EDGEDETECT = 18;
    public const PREVIEW_SPREAD = 19;
    public const PREVIEW_SOLARIZE = 20;
    public const PREVIEW_SHADE = 21;
    public const PREVIEW_RAISE = 22;
    public const PREVIEW_SEGMENT = 23;
    public const PREVIEW_SWIRL = 24;
    public const PREVIEW_IMPLODE = 25;
    public const PREVIEW_WAVE = 26;
    public const PREVIEW_OILPAINT = 27;
    public const PREVIEW_CHARCOALDRAWING = 28;
    public const PREVIEW_JPEG = 29;
    public const RENDERINGINTENT_UNDEFINED = 0;
    public const RENDERINGINTENT_SATURATION = 1;
    public const RENDERINGINTENT_PERCEPTUAL = 2;
    public const RENDERINGINTENT_ABSOLUTE = 3;
    public const RENDERINGINTENT_RELATIVE = 4;
    public const INTERLACE_UNDEFINED = 0;
    public const INTERLACE_NO = 1;
    public const FILLRULE_UNDEFINED = 0;
    public const FILLRULE_EVENODD = 1;
    public const FILLRULE_NONZERO = 2;
    public const PATHUNITS_USERSPACE = 0;
    public const PATHUNITS_USERSPACEONUSE = 1;
    public const PATHUNITS_OBJECTBOUNDINGBOX = 2;
    public const LINECAP_UNDEFINED = 0;
    public const LINECAP_BUTT = 1;
    public const LINECAP_ROUND = 2;
    public const LINECAP_SQUARE = 3;
    public const LINEJOIN_UNDEFINED = 0;
    public const LINEJOIN_MITER = 1;
    public const LINEJOIN_ROUND = 2;
    public const LINEJOIN_BEVEL = 3;
    public const RESOURCETYPE_UNDEFINED = 0;
    public const RESOURCETYPE_AREA = 0;
    public const RESOURCETYPE_DISK = 1;
    public const RESOURCETYPE_FILE = 2;
    public const RESOURCETYPE_MAP = 3;
    public const RESOURCETYPE_MEMORY = 4;
    public const DISPOSE_UNDEFINED = 0;
    public const DISPOSE_NONE = 1;
    public const DISPOSE_BACKGROUND = 2;
    public const DISPOSE_PREVIOUS = 3;
    public const QUANTUM_DEPTH = 16;
    public const QUANTUM = 131071;
    public const VERSION_LIB = 2696704;
    public const VERSION_NUM = 1003046;
    public const VERSION_TXT = '1.3.46';

    /**
     * The Gmagick constructor.
     *
     * @link https://php.net/manual/en/gmagick.construct.php
     *
     * @param string|null $filename [optional] The path to an image to load or array of paths.
     */
    public function __construct($filename = null) {}

    /**
     * Returns the image as a string.
     *
     * An empty string is returned if the object has no images or the image has no format.
     *
     * @return string The contents of the image.
     */
    public function __toString() {}

    /**
     * Applies a threshold to each pixel, computed from the pixels around it.
     *
     * @since 2.0.1RC2
     *
     * @param int $width  Width of the area around each pixel.
     * @param int $height Height of the area around each pixel.
     * @param int $offset Value subtracted from the mean of the area.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function adaptivethresholdimage($width, $height, $offset) {}

    /**
     * Adds new image to Gmagick object from the current position of the source object.
     * After the operation iterator position is moved at the end of the list.
     *
     * @link https://php.net/manual/en/gmagick.addimage.php
     *
     * @param Gmagick $source The source Gmagick object.
     *
     * @return Gmagick The Gmagick object with image added.
     *
     * @throws GmagickException On error.
     */
    public function addimage($source) {}

    /**
     * Adds random noise to the image.
     *
     * @link https://php.net/manual/en/gmagick.addnoiseimage.php
     *
     * @param int $noise_type The type of the noise. One of the Gmagick::NOISE_* constants.
     *
     * @return Gmagick The Gmagick object with noise added.
     *
     * @throws GmagickException On error.
     */
    public function addnoiseimage($noise_type) {}

    /**
     * Transforms the image using the affine matrix of a GmagickDraw object.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickDraw $drawing_wand The GmagickDraw object with the affine matrix.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function affinetransformimage($drawing_wand) {}

    /**
     * Annotates an image with text.
     *
     * @link https://php.net/manual/en/gmagick.annotateimage.php
     *
     * @param GmagickDraw $drawing_wand The GmagickDraw object that contains settings for drawing the text.
     * @param float       $x            Horizontal offset in pixels to the left of text.
     * @param float       $y            Vertical offset in pixels to the baseline of text.
     * @param float       $angle        The angle at which to write the text.
     * @param string      $text         The string to draw.
     *
     * @return Gmagick The Gmagick object with annotation made.
     *
     * @throws GmagickException On error.
     */
    public function annotateimage($drawing_wand, $x, $y, $angle, $text) {}

    /**
     * Joins the images of the sequence into a single image.
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function appendimages() {}

    /**
     * Averages the images of the sequence into a single image.
     *
     * @since 2.0.1RC2
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function averageimages() {}

    /**
     * Turns to black the pixels that are below a threshold, leaving the other ones unchanged.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $threshold The threshold color.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function blackthresholdimage($threshold) {}

    /**
     * Adds blur filter to image.
     *
     * @link https://php.net/manual/en/gmagick.blurimage.php
     *
     * @param float $radius Blur radius.
     * @param float $sigma  Standard deviation
     *
     * @return Gmagick The blurred Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function blurimage($radius, $sigma) {}

    /**
     * Surrounds the image with a border of the color defined by the bordercolor GmagickPixel object or a color string.
     *
     * @link https://php.net/manual/en/gmagick.borderimage.php
     *
     * @param GmagickPixel|string $color  GmagickPixel object or a string containing the border color.
     * @param int                 $width  Border width.
     * @param int                 $height Border height.
     *
     * @return Gmagick The Gmagick object with border defined.
     *
     * @throws GmagickException On error.
     */
    public function borderimage($color, $width, $height) {}

    /**
     * Simulates a charcoal drawing.
     *
     * @link https://php.net/manual/en/gmagick.charcoalimage.php
     *
     * @param float $radius The radius of the Gaussian, in pixels, not counting the center pixel.
     * @param float $sigma  The standard deviation of the Gaussian, in pixels.
     *
     * @return Gmagick The Gmagick object with charcoal simulation.
     *
     * @throws GmagickException On error.
     */
    public function charcoalimage($radius, $sigma) {}

    /**
     * Removes a region of an image and collapses the image to occupy the removed portion.
     *
     * @link https://php.net/manual/en/gmagick.chopimage.php
     *
     * @param int $width  Width of the chopped area.
     * @param int $height Height of the chopped area.
     * @param int $x      X origo of the chopped area.
     * @param int $y      Y origo of the chopped area.
     *
     * @return Gmagick The chopped Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function chopimage($width, $height, $x, $y) {}

    /**
     * Clears all resources associated to Gmagick object.
     *
     * @link https://php.net/manual/en/gmagick.clear.php
     *
     * @return Gmagick The cleared Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function clear() {}

    /**
     * Clips the image along the first path of its 8BIM profile, if present.
     *
     * @since 2.0.1RC2
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function clipimage() {}

    /**
     * Clips the image along a named path of its 8BIM profile, if present.
     *
     * @since 2.0.1RC2
     *
     * @param string $pathname The name of the path. Use a number preceded by # for a numbered path (for example #1).
     * @param bool   $inside   TRUE if the following operations affect the inside of the path, FALSE for the outside.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function clippathimage($pathname, $inside) {}

    /**
     * Creates a copy of the Gmagick object.
     *
     * @return Gmagick A new Gmagick object with the same images.
     *
     * @throws GmagickException On error.
     */
    public function cloneimage() {}

    /**
     * Merges the images of a sequence, taking into account their offsets and disposal methods.
     *
     * Every image of the resulting sequence is a full frame, as large as the first one.
     *
     * @since 1.1.2RC1
     *
     * @return Gmagick A new Gmagick object with the resulting images.
     *
     * @throws GmagickException On error.
     */
    public function coalesceimages() {}

    /**
     * Applies an ASC CDL color correction to the image.
     *
     * @since 2.0.1RC2
     *
     * @param string $color_correction_collection The parameters of the color correction.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function colordecisionlist($color_correction_collection) {}

    /**
     * Changes the color of the pixels that match the one at the given position, and of their neighbors.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $fill        The fill color.
     * @param float               $fuzz        How much two colors may differ and still be considered the same.
     * @param GmagickPixel|string $bordercolor The color of the border that stops the fill.
     * @param int                 $x           X coordinate of the starting position.
     * @param int                 $y           Y coordinate of the starting position.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function colorfloodfillimage($fill, $fuzz, $bordercolor, $x, $y) {}

    /**
     * Blends a color with every pixel of the image.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $colorize The color to blend.
     * @param GmagickPixel|string $opacity  The opacity of the color.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function colorizeimage($colorize, $opacity) {}

    /**
     * Adds a comment to your image.
     *
     * @link https://php.net/manual/en/gmagick.commentimage.php
     *
     * @param string $comment The comment to add.
     *
     * @return Gmagick The Gmagick object with comment added.
     *
     * @throws GmagickException On error.
     */
    public function commentimage($comment) {}

    /**
     * Compares some channels of the image with the ones of another image.
     *
     * @since 2.0.1RC2
     *
     * @param Gmagick $reference The image to compare with.
     * @param int     $channel   The channels to compare. One or more of the Gmagick::CHANNEL_* constants.
     * @param int     $metric    One of the Gmagick::METRIC_* constants.
     *
     * @return array{Gmagick, float} An array with two items: a Gmagick object with the difference image, and the distortion as a float.
     *
     * @throws GmagickException On error.
     */
    public function compareimagechannels($reference, $channel, $metric) {}

    /**
     * Compares the image with another image.
     *
     * @since 2.0.1RC2
     *
     * @param Gmagick $reference The image to compare with.
     * @param int     $metric    One of the Gmagick::METRIC_* constants.
     *
     * @return array{Gmagick, float} An array with two items: a Gmagick object with the difference image, and the distortion as a float.
     *
     * @throws GmagickException On error.
     */
    public function compareimages($reference, $metric) {}

    /**
     * Composite one image onto another at the specified offset.
     *
     * @link https://php.net/manual/en/gmagick.compositeimage.php
     *
     * @param Gmagick $source  Gmagick object which holds the composite image.
     * @param int     $COMPOSE Composite operator.
     * @param int     $x       The column offset of the composited image.
     * @param int     $y       The row offset of the composited image.
     *
     * @return Gmagick The Gmagick object with compositions.
     *
     * @throws GmagickException On error.
     */
    public function compositeimage($source, $COMPOSE, $x, $y) {}

    /**
     * Changes the difference between the lighter and the darker parts of the image.
     *
     * @since 2.0.1RC2
     *
     * @param bool $sharpen TRUE to increase the contrast, FALSE to reduce it.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function contrastimage($sharpen) {}

    /**
     * Applies a custom convolution kernel to the image.
     *
     * @since 2.0.1RC2
     *
     * @param float[] $kernel The values of a square kernel, row by row (for example 9 values for a 3x3 kernel).
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function convolveimage($kernel) {}

    /**
     * Extracts a region of the image.
     *
     * @link https://php.net/manual/en/gmagick.cropimage.php
     *
     * @param int $width  The width of the crop.
     * @param int $height The height of the crop.
     * @param int $x      The X coordinate of the cropped region's top left corner.
     * @param int $y      The Y coordinate of the cropped region's top left corner.
     *
     * @return Gmagick The cropped Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function cropimage($width, $height, $x, $y) {}

    /**
     * Creates a fixed size thumbnail by first scaling the image down and cropping a specified area from the center.
     *
     * @link https://php.net/manual/en/gmagick.cropthumbnailimage.php
     *
     * @param int $width  The width of the thumbnail.
     * @param int $height The Height of the thumbnail.
     *
     * @return Gmagick The cropped Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function cropthumbnailimage($width, $height) {}

    /**
     * Returns reference to the current gmagick object with image pointer at the correct sequence.
     *
     * @link https://php.net/manual/en/gmagick.current.php
     *
     * @return Gmagick Returns self on success.
     *
     * @throws GmagickException On error.
     */
    public function current() {}

    /**
     * Displaces an image's colormap by a given number of positions.
     * If you cycle the colormap a number of times you can produce a psychedelic effect.
     *
     * @link https://php.net/manual/en/gmagick.cyclecolormapimage.php
     *
     * @param int $displace The amount to displace the colormap.
     *
     * @return Gmagick Returns self on success.
     *
     * @throws GmagickException On error.
     */
    public function cyclecolormapimage($displace) {}

    /**
     * Compares each image with the next in a sequence.
     * Returns the maximum bounding region of any pixel differences it discovers.
     *
     * @link https://php.net/manual/en/gmagick.deconstructimages.php
     *
     * @return Gmagick Returns a new Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function deconstructimages() {}

    /**
     * Reduces the speckle noise in an image while preserving the edges of the original image.
     *
     * @link https://php.net/manual/en/gmagick.despeckleimage.php
     *
     * @return Gmagick The despeckled Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function despeckleimage() {}

    /**
     * Destroys the Gmagick object and frees all resources associated with it.
     *
     * @link https://php.net/manual/en/gmagick.destroy.php
     *
     * @return bool Returns TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function destroy() {}

    /**
     * Renders the GmagickDraw object on the current image.
     *
     * @link https://php.net/manual/en/gmagick.drawimage.php
     *
     * @param GmagickDraw $drawing_wand The drawing operations to render on the image.
     *
     * @return Gmagick The drawn Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function drawimage($drawing_wand) {}

    /**
     * Enhance edges within the image with a convolution filter of the given radius.
     * Use radius 0 and it will be auto-selected.
     *
     * @link https://php.net/manual/en/gmagick.edgeimage.php
     *
     * @param float $radius The radius of the operation.
     *
     * @return Gmagick The Gmagick object with edges enhanced.
     *
     * @throws GmagickException On error.
     */
    public function edgeimage($radius) {}

    /**
     * Returns a grayscale image with a three-dimensional effect.
     * We convolve the image with a Gaussian operator of the given radius and standard deviation (sigma).
     * For reasonable results, radius should be larger than sigma.
     * Use a radius of 0 and it will choose a suitable radius for you.
     *
     * @link https://php.net/manual/en/gmagick.embossimage.php
     *
     * @param float $radius The radius of the effect.
     * @param float $sigma  The sigma of the effect.
     *
     * @return Gmagick The embossed Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function embossimage($radius, $sigma) {}

    /**
     * Applies a digital filter that improves the quality of a noisy image.
     *
     * @link https://php.net/manual/en/gmagick.enhanceimage.php
     *
     * @return Gmagick The enhanced Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function enhanceimage() {}

    /**
     * Equalizes the image histogram.
     *
     * @link https://php.net/manual/en/gmagick.equalizeimage.php
     *
     * @return Gmagick The equalized Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function equalizeimage() {}

    /**
     * Changes the size of the image canvas, filling the new areas with the background color.
     *
     * @since 2.0.1RC2
     *
     * @param int $width  The new width.
     * @param int $height The new height.
     * @param int $x      X offset of the canvas.
     * @param int $y      Y offset of the canvas.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function extentimage($width, $height, $x, $y) {}

    /**
     * Merges the images of the sequence into a single image.
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function flattenimages() {}

    /**
     * Creates a vertical mirror image by reflecting the pixels around the central x-axis.
     *
     * @link https://php.net/manual/en/gmagick.flipimage.php
     *
     * @return Gmagick The flipped Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function flipimage() {}

    /**
     * Creates a horizontal mirror image by reflecting the pixels around the central y-axis.
     *
     * @link https://php.net/manual/en/gmagick.flopimage.php
     *
     * @return Gmagick The flopped Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function flopimage() {}

    /**
     * Adds a simulated three-dimensional border around the image.
     * The width and height specify the border width of the vertical and horizontal sides of the frame.
     * The inner and outer bevels indicate the width of the inner and outer shadows of the frame.
     *
     * @link https://php.net/manual/en/gmagick.frameimage.php
     *
     * @param GmagickPixel|string $color       GmagickPixel object or a string representing the matte color.
     * @param int                 $width       The width of the border.
     * @param int                 $height      The height of the border.
     * @param int                 $inner_bevel The inner bevel width.
     * @param int                 $outer_bevel The outer bevel width.
     *
     * @return Gmagick The framed Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function frameimage($color, $width, $height, $inner_bevel, $outer_bevel) {}

    /**
     * Gamma-corrects an image.
     * The same image viewed on different devices will have perceptual differences in the way the image's intensities
     * are represented on the screen. Specify individual gamma levels for the red, green, and blue channels,
     * or adjust all three with the gamma parameter. Values typically range from 0.8 to 2.3.
     *
     * @link https://php.net/manual/en/gmagick.gammaimage.php
     *
     * @param float $gamma The amount of gamma-correction.
     *
     * @return Gmagick The gamma corrected Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function gammaimage($gamma) {}

    /**
     * Returns the GraphicsMagick API copyright as a string.
     *
     * @link https://php.net/manual/en/gmagick.getcopyright.php
     *
     * @return string Returns a string containing the copyright notice of GraphicsMagick and Magickwand C API.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getcopyright() {}

    /**
     * Returns the filename associated with an image sequence.
     *
     * @link https://php.net/manual/en/gmagick.getfilename.php
     *
     * @return string Returns a string on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getfilename() {}

    /**
     * Returns a new Gmagick object with a copy of the current image.
     *
     * @return Gmagick A new Gmagick object with the current image.
     *
     * @throws GmagickException On error.
     */
    public function getimage() {}

    /**
     * Returns the value of an attribute of the image.
     *
     * @since 2.0.1RC2
     *
     * @param string $key The name of the attribute.
     *
     * @return string|false The value of the attribute, or FALSE if it is not set.
     */
    public function getimageattribute($key) {}

    /**
     * Returns the image background color.
     *
     * @link https://php.net/manual/en/gmagick.getimagebackgroundcolor.php
     *
     * @return GmagickPixel Returns a GmagickPixel set to the background color of the image.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagebackgroundcolor() {}

    /**
     * Returns the image as a string.
     *
     * The image must have a format.
     *
     * @return string The contents of the image.
     *
     * @throws GmagickException On error.
     */
    public function getimageblob() {}

    /**
     * Returns the chromaticity blue primary point for the image.
     *
     * @link https://php.net/manual/en/gmagick.getimageblueprimary.php
     *
     * @return array{x: float, y: float} Array consisting of "x" and "y" coordinates of point.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageblueprimary() {}

    /**
     * Returns the image border color.
     *
     * @link https://php.net/manual/en/gmagick.getimagebordercolor.php
     *
     * @return GmagickPixel GmagickPixel object representing the color of the border.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagebordercolor() {}

    /**
     * Returns the area to keep in order to remove the border of the image.
     *
     * The whole image is returned if no border is found.
     *
     * @since 2.0.1RC2
     *
     * @param float $fuzz How much two colors may differ and still be considered the same. Use 0 for an exact match.
     *
     * @return array{width: float, height: float, x: float, y: float} An array with the keys "width", "height", "x" and "y".
     *
     * @throws GmagickException On error.
     */
    public function getimageboundingbox($fuzz) {}

    /**
     * Gets the depth for a particular image channel.
     *
     * @link https://php.net/manual/en/gmagick.getimagechanneldepth.php
     *
     * @param int $channel_type
     *
     * @return int Depth of image channel.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagechanneldepth($channel_type) {}

    /**
     * Returns the lowest and the highest values of some channels of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $channel One or more of the Gmagick::CHANNEL_* constants.
     *
     * @return array{minima: int, maxima: int} An array with the keys "minima" and "maxima".
     *
     * @throws GmagickException On error.
     */
    public function getimagechannelextrema($channel) {}

    /**
     * Returns the mean and the standard deviation of some channels of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $channel One or more of the Gmagick::CHANNEL_* constants.
     *
     * @return array{mean: float, standardDeviation: float} An array with the keys "mean" and "standardDeviation".
     *
     * @throws GmagickException On error.
     */
    public function getimagechannelmean($channel) {}

    /**
     * Returns a color of the colormap of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $index The position of the color in the colormap.
     *
     * @return GmagickPixel The color.
     *
     * @throws GmagickException On error.
     */
    public function getimagecolormapcolor($index) {}

    /**
     * Returns the color of the specified colormap index.
     *
     * @link https://php.net/manual/en/gmagick.getimagecolors.php
     *
     * @return int The number of colors in image.
     *
     * @throws GmagickException On error
     */
    #[Pure]
    public function getimagecolors() {}

    /**
     * Gets the image colorspace.
     *
     * @link https://php.net/manual/en/gmagick.getimagecolorspace.php
     *
     * @return int Colorspace
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagecolorspace() {}

    /**
     * Returns the composite operator associated with the image.
     *
     * @link https://php.net/manual/en/gmagick.getimagecompose.php
     *
     * @return int Returns the composite operator associated with the image.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagecompose() {}

    /**
     * Returns the compression type of the image.
     *
     * @since 1.1.6RC3
     *
     * @return int One of the Gmagick::COMPRESSION_* constants.
     */
    public function getimagecompression() {}

    /**
     * Gets the image delay.
     *
     * @link https://php.net/manual/en/gmagick.getimagedelay.php
     *
     * @return int Returns the composite operator associated with the image.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagedelay() {}

    /**
     * Gets the depth of the image.
     *
     * @link https://php.net/manual/en/gmagick.getimagedepth.php
     *
     * @return int Image depth.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagedepth() {}

    /**
     * Gets the image disposal method.
     *
     * @link https://php.net/manual/en/gmagick.getimagedispose.php
     *
     * @return int Returns the dispose method on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagedispose() {}

    /**
     * Gets the extrema for the image.
     *
     * @link https://php.net/manual/en/gmagick.getimageextrema.php
     *
     * @return array{min: int, max: int} Returns an associative array with the keys "min" and "max".
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageextrema() {}

    /**
     * Returns the filename of a particular image in a sequence.
     *
     * @link https://php.net/manual/en/gmagick.getimagefilename.php
     *
     * @return string Returns a string with the filename of the image
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagefilename() {}

    /**
     * Returns the format of a particular image in a sequence.
     *
     * @link https://php.net/manual/en/gmagick.getimageformat.php
     *
     * @return string Returns a string containing the image format on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageformat() {}

    /**
     * Returns how much two colors of the image may differ and still be considered the same.
     *
     * @since 2.0.1RC2
     *
     * @return float The fuzz of the image.
     *
     * @throws GmagickException On error.
     */
    public function getimagefuzz() {}

    /**
     * Gets the image gamma.
     *
     * @link https://php.net/manual/en/gmagick.getimagegamma.php
     *
     * @return float Returns the image gamma on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagegamma() {}

    /**
     * Returns the size of the image.
     *
     * @return array{width: int, height: int} An array with the keys "width" and "height".
     *
     * @throws GmagickException On error.
     */
    public function getimagegeometry() {}

    /**
     * Returns the gravity of the image.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::GRAVITY_* constants.
     *
     * @throws GmagickException On error.
     */
    public function getimagegravity() {}

    /**
     * Returns the chromaticy green primary point.
     *
     * @link https://php.net/manual/en/gmagick.getimagegreenprimary.php
     *
     * @return array{x: float, y: float} Returns an array with the keys "x" and "y" on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagegreenprimary() {}

    /**
     * Returns the image height.
     *
     * @link https://php.net/manual/en/gmagick.getimageheight.php
     *
     * @return int Returns the image height in pixels.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageheight() {}

    /**
     * Gets the image histogram.
     *
     * @link https://php.net/manual/en/gmagick.getimagehistogram.php
     *
     * @return GmagickPixel[] Returns the image histogram as an array of GmagickPixel objects.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagehistogram() {}

    /**
     * Returns the index of the current active image within the Gmagick object.
     *
     * @link https://php.net/manual/en/gmagick.getimageindex.php
     *
     * @return int Index of current active image.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageindex() {}

    /**
     * Gets the image interlace scheme.
     *
     * @link https://php.net/manual/en/gmagick.getimageinterlacescheme.php
     *
     * @return int Returns the interlace scheme as an integer on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageinterlacescheme() {}

    /**
     * Gets the image iterations.
     *
     * @link https://php.net/manual/en/gmagick.getimageiterations.php
     *
     * @return int Returns the image iterations as an integer.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageiterations() {}

    /**
     * Checks if the image has a matte channel.
     *
     * @link https://php.net/manual/en/gmagick.getimagematte.php
     *
     * @return bool Returns TRUE if the image has a matte channel, otherwise FALSE.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagematte() {}

    /**
     * Returns the image matte color.
     *
     * @link https://php.net/manual/en/gmagick.getimagemattecolor.php
     *
     * @return GmagickPixel Returns GmagickPixel object on success.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagemattecolor() {}

    /**
     * Returns the size and the offset of the page of the image.
     *
     * This method is available only with the versions of GraphicsMagick that support it.
     *
     * @since 1.1.7RC3
     *
     * @return array{width: int, height: int, x: int, y: int} An array with the keys "width", "height", "x" and "y".
     *
     * @throws GmagickException On error.
     */
    public function getimagepage() {}

    /**
     * Returns the named image profile.
     *
     * @link https://php.net/manual/en/gmagick.getimageprofile.php
     *
     * @param string $name
     *
     * @return string Returns a string containing the image profile.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageprofile($name) {}

    /**
     * Returns the chromaticity red primary point.
     *
     * @link https://php.net/manual/en/gmagick.getimageredprimary.php
     *
     * @return array{x: float, y: float} Returns the chromaticity red primary point as an array with the keys "x" and "y".
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageredprimary() {}

    /**
     * Gets the image rendering intent.
     *
     * @link https://php.net/manual/en/gmagick.getimagerenderingintent.php
     *
     * @return int Extracts a region of the image and returns it as a a new wand.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagerenderingintent() {}

    /**
     * Gets the image X and Y resolution.
     *
     * @link https://php.net/manual/en/gmagick.getimageresolution.php
     *
     * @return array{x: float, y: float} Returns the resolution as an array.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimageresolution() {}

    /**
     * Returns the image type used when the image is saved.
     *
     * It may differ from the current type of the image.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::IMGTYPE_* constants.
     *
     * @throws GmagickException On error.
     */
    public function getimagesavedtype() {}

    /**
     * Returns the whole image sequence as a string.
     *
     * Every image of the sequence must have a format.
     *
     * @return string The contents of the image sequence.
     *
     * @throws GmagickException On error.
     */
    public function getimagesblob() {}

    /**
     * Gets the image scene.
     *
     * @link https://php.net/manual/en/gmagick.getimagescene.php
     *
     * @return int Returns the image scene.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagescene() {}

    /**
     * Generates an SHA-256 message digest for the image pixel stream.
     *
     * @link https://php.net/manual/en/gmagick.getimagesignature.php
     *
     * @return string Returns a string containing the SHA-256 hash of the file.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagesignature() {}

    /**
     * Gets the potential image type.
     *
     * @link https://php.net/manual/en/gmagick.getimagetype.php
     *
     * @return int Returns the potential image type.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagetype() {}

    /**
     * Gets the image units of resolution.
     *
     * @link https://php.net/manual/en/gmagick.getimageunits.php
     *
     * @return int Returns the image units of resolution.
     */
    #[Pure]
    public function getimageunits() {}

    /**
     * Returns the method used for the pixels outside the image.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::VIRTUALPIXELMETHOD_* constants.
     *
     * @throws GmagickException On error.
     */
    public function getimagevirtualpixelmethod() {}

    /**
     * Returns the chromaticity white point.
     *
     * @link https://php.net/manual/en/gmagick.getimagewhitepoint.php
     *
     * @return array{x: float, y: float} Returns the chromaticity white point as an associative array with the keys "x" and "y".
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagewhitepoint() {}

    /**
     * Returns the width of the image.
     *
     * @link https://php.net/manual/en/gmagick.getimagewidth.php
     *
     * @return int Returns the image width.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getimagewidth() {}

    /**
     * Returns the number of images in the object.
     *
     * @return int The number of images.
     */
    public function getnumberimages() {}

    /**
     * Returns the GraphicsMagick package name.
     *
     * @link https://php.net/manual/en/gmagick.getpackagename.php
     *
     * @return string Returns the GraphicsMagick package name as a string.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getpackagename() {}

    /**
     * Returns the Gmagick quantum depth.
     *
     * @link https://php.net/manual/en/gmagick.getquantumdepth.php
     *
     * @return array{quantumDepthLong: int, quantumDepthString: string} Returns the Gmagick quantum depth.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getquantumdepth() {}

    /**
     * Returns the GraphicsMagick release date as a string.
     *
     * @link https://php.net/manual/en/gmagick.getreleasedate.php
     *
     * @return string Returns the GraphicsMagick release date as a string.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getreleasedate() {}

    /**
     * Returns the limit of a resource.
     *
     * @param int $type One of the Gmagick::RESOURCETYPE_* constants.
     *
     * @return int The limit of the resource.
     */
    public function getresourcelimit($type) {}

    /**
     * Gets the horizontal and vertical sampling factor.
     *
     * @link https://php.net/manual/en/gmagick.getsamplingfactors.php
     *
     * @return float[] Returns the horizontal and vertical sampling factors of the image.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getsamplingfactors() {}

    /**
     * Returns the size associated with the Gmagick object.
     *
     * @link https://php.net/manual/en/gmagick.getsize.php
     *
     * @return array{columns: int, rows: int} Returns the size associated with the Gmagick object as an array with the keys "columns" and "rows".
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public function getsize() {}

    /**
     * Returns the GraphicsMagick API version.
     *
     * This method is static since 2.0.6RC1.
     *
     * @link https://php.net/manual/en/gmagick.getversion.php
     *
     * @return array{versionNumber: int, versionString: string} Returns the GraphicsMagick API version as a string and as a number.
     *
     * @throws GmagickException On error.
     */
    #[Pure]
    public static function getversion() {}

    /**
     * Replaces the colors of the image using a Hald CLUT image as a lookup table.
     *
     * @since 2.0.1RC2
     *
     * @param Gmagick $hald The Hald CLUT image.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function haldclutimage($hald) {}

    /**
     * Checks if the object has more images.
     *
     * @link https://php.net/manual/en/gmagick.hasnextimage.php
     *
     * @return bool Returns TRUE if the object has more images when traversing the list in the forward direction, returns FALSE if there are none.
     *
     * @throws GmagickException On error.
     */
    public function hasnextimage() {}

    /**
     * Checks if the object has a previous image.
     *
     * @link https://php.net/manual/en/gmagick.haspreviousimage.php
     *
     * @return bool Returns TRUE if the object has more images when traversing the list in the reverse direction, returns FALSE if there are none.
     *
     * @throws GmagickException On error.
     */
    public function haspreviousimage() {}

    /**
     * Creates a new image that is a copy of an existing one with the image pixels "imploded" by the specified percentage.
     *
     * @link https://php.net/manual/en/gmagick.implodeimage.php
     *
     * @param float $radius The radius of the implode.
     *
     * @return Gmagick Returns imploded Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function implodeimage($radius) {}

    /**
     * Adds a label to an image.
     *
     * @link https://php.net/manual/en/gmagick.labelimage.php
     *
     * @param string $label The label to add.
     *
     * @return Gmagick Gmagick with label.
     *
     * @throws GmagickException On error.
     */
    public function labelimage($label) {}

    /**
     * Adjusts the levels of an image.
     *
     * Adjusts the levels of an image by scaling the colors falling between specified white and black points to the
     * full available quantum range. The parameters provided represent the black, mid, and white points. The black
     * point specifies the darkest color in the image. Colors darker than the black point are set to zero. Mid point
     * specifies a gamma correction to apply to the image. White point specifies the lightest color in the image.
     * Colors brighter than the white point are set to the maximum quantum value.
     *
     * @link https://php.net/manual/en/gmagick.levelimage.php
     *
     * @param float $blackPoint The image black point.
     * @param float $gamma      The gamma value.
     * @param float $whitePoint The image white point.
     * @param int   $channel    [optional] Provide any channel constant that is valid for your channel mode.
     *                          To apply to more than one channel, combine channeltype constants using bitwise operators.
     *                          Refer to this list of channel constants.
     *
     * @return Gmagick Gmagick object with image levelled.
     *
     * @throws GmagickException On error.
     */
    public function levelimage($blackPoint, $gamma, $whitePoint, $channel = Gmagick::CHANNEL_DEFAULT) {}

    /**
     * Scales an image proportionally 2x.
     *
     * @link https://php.net/manual/en/gmagick.magnifyimage.php
     *
     * @return Gmagick Magnified Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function magnifyimage() {}

    /**
     * Replaces the colors of an image with the closest color from a reference image.
     *
     * @link https://php.net/manual/en/gmagick.mapimage.php
     *
     * @param Gmagick $gmagick The reference image.
     * @param bool    $dither  Set this integer value to something other than zero to dither the mapped image.
     *
     * @return Gmagick Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function mapimage($gmagick, $dither) {}

    /**
     * Changes the transparency of the pixels that match the one at the given position, and of their neighbors.
     *
     * @since 2.0.1RC2
     *
     * @param float               $alpha       The opacity to set.
     * @param float               $fuzz        How much two colors may differ and still be considered the same.
     * @param GmagickPixel|string $bordercolor The color of the border that stops the fill.
     * @param int                 $x           X coordinate of the starting position.
     * @param int                 $y           Y coordinate of the starting position.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function mattefloodfillimage($alpha, $fuzz, $bordercolor, $x, $y) {}

    /**
     * Applies a digital filter that improves the quality of a noisy image.
     * Each pixel is replaced by the median in a set of neighboring pixels as defined by radius.
     *
     * @link https://php.net/manual/en/gmagick.medianfilterimage.php
     *
     * @param float $radius The radius of the pixel neighborhood.
     *
     * @return void Gmagick object with median filter applied.
     *
     * @throws GmagickException On error.
     */
    public function medianfilterimage($radius) {}

    /**
     * Scales an image proportionally to half its size.
     *
     * @link https://php.net/manual/en/gmagick.minifyimage.php
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function minifyimage() {}

    /**
     * Controls the brightness, saturation, and hue.
     *
     * @link https://php.net/manual/en/gmagick.modulateimage.php
     *
     * Lets you control the brightness, saturation, and hue of an image.
     * Hue is the percentage of absolute rotation from the current position.
     * For example 50 results in a counter-clockwise rotation of 90 degrees,
     * 150 results in a clockwise rotation of 90 degrees, with 0 and 200 both resulting in a rotation of 180 degrees.
     *
     * @param float $brightness The percent change in brightness (-100 thru +100).
     * @param float $saturation The percent change in saturation (-100 thru +100).
     * @param float $hue        The percent change in hue (-100 thru +100).
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function modulateimage($brightness, $saturation, $hue) {}

    /**
     * Creates a single image with the thumbnails of the images of the sequence, arranged in a grid.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickDraw $drawing_wand       The GmagickDraw object with the font and the colors to use.
     * @param string      $tile_geometry      The number of columns and rows (for example 6x4+0+0).
     * @param string      $thumbnail_geometry The size of the thumbnails and the space between them (for example 120x120+4+3).
     * @param int         $mode               One of the Gmagick::MONTAGEMODE_* constants.
     * @param string      $frame              The size of the frame around the thumbnails (for example 15x15+3+3).
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function montageimage($drawing_wand, $tile_geometry, $thumbnail_geometry, $mode, $frame) {}

    /**
     * Creates the intermediate images needed to turn every image of the sequence into the next one.
     *
     * @since 2.0.1RC2
     *
     * @param int $frames The number of images to create between two images of the sequence.
     *
     * @return Gmagick A new Gmagick object with the resulting images.
     *
     * @throws GmagickException On error.
     */
    public function morphimages($frames) {}

    /**
     * Places the images of the sequence in a single image, using their page offsets.
     *
     * @since 2.0.1RC2
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function mosaicimages() {}

    /**
     * Simulates motion blur.
     *
     * We convolve the image with a Gaussian operator of the given radius and standard deviation (sigma).
     * For reasonable results, radius should be larger than sigma.
     * Use a radius of 0 and MotionBlurImage() selects a suitable radius for you.
     * Angle gives the angle of the blurring motion.
     *
     * @link https://php.net/manual/en/gmagick.motionblurimage.php
     *
     * @param float $radius The radius of the Gaussian, in pixels, not counting the center pixel.
     * @param float $sigma  The standard deviation of the Gaussian, in pixels.
     * @param float $angle  Apply the effect along this angle.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function motionblurimage($radius, $sigma, $angle) {}

    /**
     * Negates the colors of the image.
     *
     * @param bool $gray    Whether to negate only the grayscale pixels.
     * @param int  $channel [optional] The channels to negate. One or more of the Gmagick::CHANNEL_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function negateimage($gray, $channel = Gmagick::CHANNEL_DEFAULT) {}

    /**
     * Creates a new image.
     *
     * @link https://php.net/manual/en/gmagick.newimage.php
     *
     * @param int         $width      Width of the new image
     * @param int         $height     Height of the new image.
     * @param string      $background The background color used for this image.
     * @param string|null $format     [optional] Image format.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function newimage($width, $height, $background, $format = null) {}

    /**
     * Moves to the next image.
     *
     * Associates the next image in the image list with an Gmagick object.
     *
     * @link https://php.net/manual/en/gmagick.nextimage.php
     *
     * @return bool True on success, false on failure.
     */
    public function nextimage() {}

    /**
     * Enhances the contrast of a color image.
     *
     * The optional channel parameter is no longer accepted since 2.0.6RC1.
     *
     * @link https://php.net/manual/en/gmagick.normalizeimage.php
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function normalizeimage() {}

    /**
     * Simulates an oil painting.
     *
     * Applies a special effect filter that simulates an oil painting.
     * Each pixel is replaced by the most frequent color occurring in a circular region defined by radius.
     *
     * @link https://php.net/manual/en/gmagick.oilpaintimage.php
     *
     * @param float $radius The radius of the circular neighborhood.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function oilpaintimage($radius) {}

    /**
     * Move to the previous image in the object.
     *
     * Associates the previous image in an image list with the Gmagick object.
     *
     * @link https://php.net/manual/en/gmagick.previousimage.php
     *
     * @return bool True on success, false on failure.
     *
     * @throws GmagickException On error.
     */
    public function previousimage() {}

    /**
     * Adds or removes a profile from an image.
     *
     * Adds or removes a ICC, IPTC, or generic profile from an image.
     * If the profile is NULL, it is removed from the image otherwise added.
     * Use a name of '*' and a profile of NULL to remove all profiles from the image.
     *
     * @link https://php.net/manual/en/gmagick.profileimage.php
     *
     * @param string $name    Name of profile to add or remove: ICC, IPTC, or generic profile.
     * @param string $profile The profile.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function profileimage($name, $profile) {}

    /**
     * Analyzes the colors within a reference image.
     *
     * Analyzes the colors within a reference image and chooses a fixed number of colors to represent the image.
     * The goal of the algorithm is to minimize the color difference between the input and output image while minimizing the processing time.
     *
     * @link https://php.net/manual/en/gmagick.quantizeimage.php
     *
     * @param int  $numColors    The number of colors.
     * @param int  $colorspace   Perform color reduction in this colorspace, typically RGBColorspace.
     * @param int  $treeDepth    Normally, this integer value is zero or one.
     *                           A zero or one tells Quantize to choose a optimal tree depth of Log4(number_colors).
     *                           A tree of this depth generally allows the best representation of the reference image
     *                           with the least amount of memory and the fastest computational speed.
     *                           In some cases, such as an image with low color dispersion (a few number of colors),
     *                           a value other than Log4(number_colors) is required.
     *                           To expand the color tree completely, use a value of 8.
     * @param bool $dither       A value other than zero distributes the difference between an original image and the
     *                           corresponding color reduced algorithm to neighboring pixels along a Hilbert curve.
     * @param bool $measureError A value other than zero measures the difference between the original and quantized
     *                           images. This difference is the total quantization error. The error is computed by
     *                           summing over all pixels in an image the distance squared in RGB space between each
     *                           reference pixel value and its quantized value.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function quantizeimage($numColors, $colorspace, $treeDepth, $dither, $measureError) {}

    /**
     * The quantizeimages purpose.
     *
     * Analyzes the colors within a sequence of images and chooses a fixed number of colors to represent the image.
     * The goal of the algorithm is to minimize the color difference between the input and output image while minimizing the processing time.
     *
     * @link https://php.net/manual/en/gmagick.quantizeimages.php
     *
     * @param int  $numColors    The number of colors.
     * @param int  $colorspace   Perform color reduction in this colorspace, typically RGBColorspace.
     * @param int  $treeDepth    Normally, this integer value is zero or one.
     *                           A zero or one tells Quantize to choose a optimal tree depth of Log4(number_colors).
     *                           A tree of this depth generally allows the best representation of the reference image
     *                           with the least amount of memory and the fastest computational speed.
     *                           In some cases, such as an image with low color dispersion (a few number of colors),
     *                           a value other than Log4(number_colors) is required.
     *                           To expand the color tree completely, use a value of 8.
     * @param bool $dither       A value other than zero distributes the difference between an original image and the
     *                           corresponding color reduced algorithm to neighboring pixels along a Hilbert curve.
     * @param bool $measureError A value other than zero measures the difference between the original and quantized
     *                           images. This difference is the total quantization error. The error is computed by
     *                           summing over all pixels in an image the distance squared in RGB space between eac
     *                           reference pixel value and its quantized value.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function quantizeimages($numColors, $colorspace, $treeDepth, $dither, $measureError) {}

    /**
     * Returns an array representing the font metrics.
     *
     * @link https://php.net/manual/en/gmagick.queryfontmetrics.php
     *
     * @param GmagickDraw $draw
     * @param string      $text
     *
     * @return array{characterWidth: float, characterHeight: float, ascender: float, descender: float, textWidth: float, textHeight: float, maximumHorizontalAdvance: float} The metrics of the text.
     *
     * @throws GmagickException On error.
     */
    public function queryfontmetrics($draw, $text) {}

    /**
     * Returns fonts supported by Gmagick.
     *
     * @link https://php.net/manual/en/gmagick.queryfonts.php
     *
     * @param string $pattern [optional]
     *
     * @return string[] The names of the fonts.
     *
     * @throws GmagickException On error.
     */
    public function queryfonts($pattern = '*') {}

    /**
     * Returns formats supported by Gmagick.
     *
     * @link https://php.net/manual/en/gmagick.queryformats.php
     *
     * @param string $pattern [optional]
     *
     * @return string[] The names of the formats.
     *
     * @throws GmagickException On error.
     */
    public function queryformats($pattern = '*') {}

    /**
     * Radial blurs an image.
     *
     * @link https://php.net/manual/en/gmagick.radialblurimage.php
     *
     * @param float $angle   The angle of the blur in degrees.
     * @param int   $channel [optional] Related channel.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function radialblurimage($angle, $channel = Gmagick::CHANNEL_DEFAULT) {}

    /**
     * Creates a simulated 3d button-like effect.
     *
     * Creates a simulated three-dimensional button-like effect by lightening and darkening the edges of the image.
     * Members width and height of raise_info define the width of the vertical and horizontal edge of the effect.
     *
     * @link https://php.net/manual/en/gmagick.raiseimage.php
     *
     * @param int  $width  Width of the area to raise.
     * @param int  $height Height of the area to raise.
     * @param int  $x      X coordinate.
     * @param int  $y      Y coordinate.
     * @param bool $raise  A value other than zero creates a 3-D raise effect, otherwise it has a lowered effect.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function raiseimage($width, $height, $x, $y, $raise) {}

    /**
     * Reads image from filename.
     *
     * This is an alias for readimage().
     *
     * @link https://php.net/manual/en/gmagick.read.php
     *
     * @param string $filename The image filename.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function read($filename) {}

    /**
     * Reads image from filename.
     *
     * @link https://php.net/manual/en/gmagick.readimage.php
     *
     * @param string $filename The image filename.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function readimage($filename) {}

    /**
     * Reads image from a binary string.
     *
     * @link https://php.net/manual/en/gmagick.readimageblob.php
     *
     * @param string      $imageContents Content of image.
     * @param string|null $filename      [optional] The image filename.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function readimageblob($imageContents, $filename = null) {}

    /**
     * Reads an image or image sequence from an open file descriptor.
     *
     * @link https://php.net/manual/en/gmagick.readimagefile.php
     *
     * @param resource    $filehandle The file descriptor.
     * @param string|null $filename   [optional]
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function readimagefile($filehandle, $filename = null) {}

    /**
     * Smooths the contours of an image.
     *
     * Smooths the contours of an image while still preserving edge information.
     * The algorithm works by replacing each pixel with its neighbor closest in value.
     * A neighbor is defined by radius.
     * Use a radius of 0 and Gmagick::reduceNoiseImage() selects a suitable radius for you.
     *
     * @link https://php.net/manual/en/gmagick.reducenoiseimage.php
     *
     * @param float $radius The radius of the pixel neighborhood.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function reducenoiseimage($radius) {}

    /**
     * Removes an image from the image list.
     *
     * @link https://php.net/manual/en/gmagick.removeimage.php
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function removeimage() {}

    /**
     * Removes the named image profile and returns it.
     *
     * @link https://php.net/manual/en/gmagick.removeimageprofile.php
     *
     * @param string $name Name of profile to return: ICC, IPTC, or generic profile.
     *
     * @return string The named profile.
     *
     * @throws GmagickException On error.
     */
    public function removeimageprofile($name) {}

    /**
     * Resample image to desired resolution.
     *
     * @link https://php.net/manual/en/gmagick.resampleimage.php
     *
     * @param float $xResolution The new image x resolution.
     * @param float $yResolution The new image y resolution.
     * @param int   $filter      The image filter to use.
     * @param float $blur        The blur factor where larger than 1 is blurry, smaller than 1 is sharp.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function resampleimage($xResolution, $yResolution, $filter, $blur) {}

    /**
     * Scales an image to the desired dimensions with a filter.
     *
     * @link https://php.net/manual/en/gmagick.resizeimage.php
     *
     * @param int   $width  The number of columns in the scaled image.
     * @param int   $height The number of rows in the scaled image.
     * @param int   $filter Image filter to use.
     * @param float $blur   The blur factor where larger than 1 is blurry, lesser than 1 is sharp.
     * @param bool  $fit    [optional]
     * @param bool  $legacy [optional] Added since 2.0.1RC2. Truncate the computed size instead of rounding it.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function resizeimage($width, $height, $filter, $blur, $fit = false, $legacy = false) {}

    /**
     * Offsets an image as defined by x and y.
     *
     * @link https://php.net/manual/en/gmagick.rollimage.php
     *
     * @param int $x The x offset.
     * @param int $y The y offset.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function rollimage($x, $y) {}

    /**
     * Rotates an image the specified number of degrees.
     *
     * Empty triangles left over from rotating the image are filled with the background color.
     *
     * @link https://php.net/manual/en/gmagick.rotateimage.php
     *
     * @param GmagickPixel|string $background The background pixel.
     * @param float               $degrees    The number of degrees to rotate the image.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function rotateimage($background, $degrees) {}

    /**
     * Changes the size of the image by sampling its pixels, without adding new colors.
     *
     * @param int  $cols   The new width.
     * @param int  $rows   The new height.
     * @param bool $fit    [optional] Whether the size is the maximum one, keeping the proportions of the image.
     * @param bool $legacy [optional] Truncate the computed size instead of rounding it.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function sampleimage($cols, $rows, $fit = false, $legacy = false) {}

    /**
     * Scales the size of an image to the given dimensions.
     *
     * The other parameter will be calculated if 0 is passed as either param.
     *
     * @link https://php.net/manual/en/gmagick.scaleimage.php
     *
     * @param int  $width  The number of columns in the scaled image.
     * @param int  $height The number of rows in the scaled image.
     * @param bool $fit    [optional]
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function scaleimage($width, $height, $fit = false) {}

    /**
     * Separates a channel from the image and returns a grayscale image.
     *
     * A channel is a particular color component of each pixel in the image.
     *
     * @link https://php.net/manual/en/gmagick.separateimagechannel.php
     *
     * @param int $channel Identify which channel to extract:
     *                     RedChannel, GreenChannel, BlueChannel, OpacityChannel,
     *                     CyanChannel, MagentaChannel, YellowChannel, BlackChannel.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function separateimagechannel($channel) {}

    /**
     * Sets the object's default compression quality.
     *
     * @link https://php.net/manual/en/gmagick.setcompressionquality.php
     *
     * @param int $quality
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setcompressionquality($quality) {}

    /**
     * Sets the sample depth used when reading formats that do not state it, like raw images.
     *
     * @since 2.0.1RC2
     *
     * @param int $depth The sample depth.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setdepth($depth) {}

    /**
     * Sets the filename before you read or write the image.
     *
     * @link https://php.net/manual/en/gmagick.setfilename.php
     *
     * @param string $filename The image filename.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setfilename($filename) {}

    /**
     * Sets the format used when reading files or strings.
     *
     * Use setimageformat() to set the format used when writing.
     *
     * @since 2.0.1RC2
     *
     * @param string $format The format (for example BMP).
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setformat($format) {}

    /**
     * Replaces the current image with the current image of another Gmagick object.
     *
     * @param Gmagick $replace The Gmagick object with the replacement image.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimage($replace) {}

    /**
     * Sets the value of an attribute of the image.
     *
     * @since 2.0.1RC2
     *
     * @param string $key       The name of the attribute.
     * @param string $attribute The value of the attribute.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageattribute($key, $attribute) {}

    /**
     * Sets the image background color.
     *
     * @link https://php.net/manual/en/gmagick.setimagebackgroundcolor.php
     *
     * @param GmagickPixel|string $color The background pixel wand.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagebackgroundcolor($color) {}

    /**
     * Sets the image chromaticity blue primary point.
     *
     * @link https://php.net/manual/en/gmagick.setimageblueprimary.php
     *
     * @param float $x The blue primary x-point.
     * @param float $y The blue primary y-point.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageblueprimary($x, $y) {}

    /**
     * Sets the image border color.
     *
     * @link https://php.net/manual/en/gmagick.setimagebordercolor.php
     *
     * @param GmagickPixel|string $color The border pixel wand.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagebordercolor($color) {}

    /**
     * Sets the depth of a particular image channel.
     *
     * @link https://php.net/manual/en/gmagick.setimagechanneldepth.php
     *
     * @param int $channel Identify which channel to extract: RedChannel, GreenChannel, BlueChannel,
     *                     OpacityChannel, CyanChannel, MagentaChannel, YellowChannel, BlackChannel.
     * @param int $depth   The image depth in bits.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagechanneldepth($channel, $depth) {}

    /**
     * Sets a color of the colormap of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int                 $index The position of the color in the colormap.
     * @param GmagickPixel|string $color The color.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagecolormapcolor($index, $color) {}

    /**
     * Sets the image colorspace.
     *
     * @link https://php.net/manual/en/gmagick.setimagecolorspace.php
     *
     * @param int $colorspace The image colorspace: UndefinedColorspace, RGBColorspace, GRAYColorspace,
     *                        TransparentColorspace, OHTAColorspace, XYZColorspace, YCbCrColorspace, YCCColorspace,
     *                        YIQColorspace, YPbPrColorspace, YPbPrColorspace, YUVColorspace, CMYKColorspace,
     *                        sRGBColorspace, HSLColorspace, or HWBColorspace.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagecolorspace($colorspace) {}

    /**
     * Sets the image composite operator.
     *
     * @link https://php.net/manual/en/gmagick.setimagecompose.php
     *
     * @param int $composite The image composite operator.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagecompose($composite) {}

    /**
     * Sets the compression type of the image.
     *
     * @since 1.1.6RC3
     *
     * @param int $compression One of the Gmagick::COMPRESSION_* constants.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagecompression($compression) {}

    /**
     * Sets the image delay.
     *
     * @link https://php.net/manual/en/gmagick.setimagedelay.php
     *
     * @param int $delay The image delay in 1/100th of a second.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagedelay($delay) {}

    /**
     * Sets the image depth.
     *
     * @link https://php.net/manual/en/gmagick.setimagedepth.php
     *
     * @param int $depth The image depth in bits: 8, 16, or 32.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagedepth($depth) {}

    /**
     * Sets the image disposal method.
     *
     * @link https://php.net/manual/en/gmagick.setimagedispose.php
     *
     * @param int $disposeType The image disposal type.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagedispose($disposeType) {}

    /**
     * Sets the filename of a particular image in a sequence.
     *
     * @link https://php.net/manual/en/gmagick.setimagefilename.php
     *
     * @param string $filename The image filename.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagefilename($filename) {}

    /**
     * Sets the format of a particular image in a sequence.
     *
     * @link https://php.net/manual/en/gmagick.setimageformat.php
     *
     * @param string $imageFormat The image format.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageformat($imageFormat) {}

    /**
     * Sets how much two colors of the image may differ and still be considered the same.
     *
     * @since 2.0.1RC2
     *
     * @param float $fuzz The fuzz of the image.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagefuzz($fuzz) {}

    /**
     * Sets the image gamma.
     *
     * @link https://php.net/manual/en/gmagick.setimagegamma.php
     *
     * @param float $gamma The image gamma.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagegamma($gamma) {}

    /**
     * Sets the gravity of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $gravity One of the Gmagick::GRAVITY_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagegravity($gravity) {}

    /**
     * Sets the image chromaticity green primary point.
     *
     * @link https://php.net/manual/en/gmagick.setimagegreenprimary.php
     *
     * @param float $x The chromaticity green primary x-point.
     * @param float $y The chromaticity green primary y-point.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagegreenprimary($x, $y) {}

    /**
     * Sets the iterator to the position in the image list specified with the index parameter.
     *
     * @link https://php.net/manual/en/gmagick.setimageindex.php
     *
     * @param int $index The scene number.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageindex($index) {}

    /**
     * Sets the interlace scheme of the image.
     *
     * @link https://php.net/manual/en/gmagick.setimageinterlacescheme.php
     *
     * @param int $interlace The image interlace scheme: NoInterlace, LineInterlace, PlaneInterlace, PartitionInterlace.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageinterlacescheme($interlace) {}

    /**
     * Sets the image iterations.
     *
     * @link https://php.net/manual/en/gmagick.setimageiterations.php
     *
     * @param int $iterations The image delay in 1/100th of a second.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageiterations($iterations) {}

    /**
     * Sets the matte color of the image.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $color The matte color.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagemattecolor($color) {}

    /**
     * Sets an option of an image format.
     *
     * @since 2.0.1RC2
     *
     * @param string $format The image format (for example jpeg).
     * @param string $key    The name of the option.
     * @param string $value  The value of the option.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageoption($format, $key, $value) {}

    /**
     * Sets the size and the offset of the page of the image.
     *
     * This method is available only with the versions of GraphicsMagick that support it.
     *
     * @since 1.1.7RC3
     *
     * @param int $width  The width of the page.
     * @param int $height The height of the page.
     * @param int $x      X offset of the page.
     * @param int $y      Y offset of the page.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagepage($width, $height, $x, $y) {}

    /**
     * Adds a named profile to the Gmagick object.
     *
     * If a profile with the same name already exists, it is replaced.
     * This method differs from the Gmagick::profileimage() method in that it does not apply any CMS color profiles.
     *
     * @link https://php.net/manual/en/gmagick.setimageprofile.php
     *
     * @param string $name    Name of profile to add or remove: ICC, IPTC, or generic profile.
     * @param string $profile The profile.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageprofile($name, $profile) {}

    /**
     * Sets the image chromaticity red primary point.
     *
     * @link https://php.net/manual/en/gmagick.setimageredprimary.php
     *
     * @param float $x The red primary x-point.
     * @param float $y The red primary y-point.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageredprimary($x, $y) {}

    /**
     * Sets the image rendering intent.
     *
     * @link https://php.net/manual/en/gmagick.setimagerenderingintent.php
     *
     * @param int $rendering_intent The image rendering intent: UndefinedIntent, SaturationIntent,
     *                              PerceptualIntent, AbsoluteIntent, or RelativeIntent.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagerenderingintent($rendering_intent) {}

    /**
     * Sets the image resolution.
     *
     * @link https://php.net/manual/en/gmagick.setimageresolution.php
     *
     * @param float $xResolution The image x resolution.
     * @param float $yResolution The image y resolution.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageresolution($xResolution, $yResolution) {}

    /**
     * Sets the image type used when the image is saved.
     *
     * @since 2.0.1RC2
     *
     * @param int $type One of the Gmagick::IMGTYPE_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagesavedtype($type) {}

    /**
     * Sets the image scene.
     *
     * @link https://php.net/manual/en/gmagick.setimagescene.php
     *
     * @param int $scene The image scene number.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagescene($scene) {}

    /**
     * Sets the image type.
     *
     * @link https://php.net/manual/en/gmagick.setimagetype.php
     *
     * @param int $imgType The image type: UndefinedType, BilevelType, GrayscaleType, GrayscaleMatteType, PaletteType,
     *                     PaletteMatteType, TrueColorType, TrueColorMatteType, ColorSeparationType,
     *                     ColorSeparationMatteType, or OptimizeType.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagetype($imgType) {}

    /**
     * Sets the image units of resolution.
     *
     * @link https://php.net/manual/en/gmagick.setimageunits.php
     *
     * @param int $resolution The image units of resolution : Undefinedresolution, PixelsPerInchResolution,
     *                        or PixelsPerCentimeterResolution.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimageunits($resolution) {}

    /**
     * Sets the method used for the pixels outside the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $method One of the Gmagick::VIRTUALPIXELMETHOD_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagevirtualpixelmethod($method) {}

    /**
     * Sets the image chromaticity white point.
     *
     * @link https://php.net/manual/en/gmagick.setimagewhitepoint.php
     *
     * @param float $x The white x-point.
     * @param float $y The white y-point.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setimagewhitepoint($x, $y) {}

    /**
     * Sets the interlace scheme of the object.
     *
     * @param int $interlace_scheme One of the Gmagick::INTERLACE_* constants.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setinterlacescheme($interlace_scheme) {}

    /**
     * Sets the resolution of the object.
     *
     * @since 2.0.0RC1
     *
     * @param float $x_resolution The horizontal resolution.
     * @param float $y_resolution The vertical resolution.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setresolution($x_resolution, $y_resolution) {}

    /**
     * Sets the units of the resolution of the object.
     *
     * @since 2.0.1RC2
     *
     * @param int $resolution_type One of the Gmagick::RESOLUTION_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setresolutionunits($resolution_type) {}

    /**
     * Sets the limit of a resource.
     *
     * @param int $type  One of the Gmagick::RESOURCETYPE_* constants.
     * @param int $limit The limit of the resource.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function setresourcelimit($type, $limit) {}

    /**
     * Sets the image sampling factors.
     *
     * @link https://php.net/manual/en/gmagick.setsamplingfactors.php
     *
     * @param array<int|float> $factors An array of doubles representing the sampling factor
     *                       for each color component (in RGB order).
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setsamplingfactors($factors) {}

    /**
     * Sets the size of the Gmagick object.
     *
     * Set it before you read a raw image format such as RGB, GRAY, or CMYK.
     *
     * @link https://php.net/manual/en/gmagick.setsize.php
     *
     * @param int $columns The width in pixels.
     * @param int $rows    The height in pixels.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function setsize($columns, $rows) {}

    /**
     * Sharpens the image.
     *
     * @since 1.1.2RC1
     *
     * @param float $radius The radius of the Gaussian, in pixels, not counting the center pixel.
     * @param float $sigma  The standard deviation of the Gaussian, in pixels.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function sharpenimage($radius, $sigma) {}

    /**
     * Removes pixels from the edges of the image.
     *
     * @since 2.0.1RC2
     *
     * @param int $columns The number of columns to remove from the left and from the right.
     * @param int $rows    The number of rows to remove from the top and from the bottom.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function shaveimage($columns, $rows) {}

    /**
     * Slides one edge of an image along the X or Y axis, creating a parallelogram.
     *
     * An X direction shear slides an edge along the X axis, while a Y direction shear slides an edge along the Y axis.
     * The amount of the shear is controlled by a shear angle. For X direction shears, x_shear is measured relative to
     * the Y axis, and similarly, for Y direction shears y_shear is measured relative to the X axis. Empty triangles
     * left over from shearing the image are filled with the background color.
     *
     * @link https://php.net/manual/en/gmagick.shearimage.php
     *
     * @param GmagickPixel|string $background The background pixel wand.
     * @param float               $xShear     The number of degrees to shear the image.
     * @param float               $yShear     The number of degrees to shear the image.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function shearimage($background, $xShear, $yShear) {}

    /**
     * Applies a solarizing effect to the image.
     *
     * Applies a special effect to the image, similar to the effect achieved in a photo darkroom by selectively
     * exposing areas of photo sensitive paper to light. Threshold ranges from 0 to QuantumRange and is a measure of
     * the extent of the solarization.
     *
     * @link https://php.net/manual/en/gmagick.solarizeimage.php
     *
     * @param int $threshold Define the extent of the solarization.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function solarizeimage($threshold) {}

    /**
     * Randomly displaces each pixel in a block.
     *
     * Special effects method that randomly displaces each pixel in a block defined by the radius parameter.
     *
     * @link https://php.net/manual/en/gmagick.spreadimage.php
     *
     * @param float $radius Choose a random pixel in a neighborhood of this extent.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function spreadimage($radius) {}

    /**
     * Hides a watermark in the image.
     *
     * @since 2.0.1RC2
     *
     * @param Gmagick $watermark_wand The image to hide.
     * @param int     $offset         The position in the image where the watermark starts.
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function steganoimage($watermark_wand, $offset) {}

    /**
     * Combines the image with another one to create a stereo anaglyph.
     *
     * @since 2.0.1RC2
     *
     * @param Gmagick $object_wand The other image of the stereo pair.
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function stereoimage($object_wand) {}

    /**
     * Strips an image of all profiles and comments.
     *
     * @link https://php.net/manual/en/gmagick.stripimage.php
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function stripimage() {}

    /**
     * Swirls the pixels about the center of the image.
     *
     * Swirls the pixels about the center of the image, where degrees indicates the sweep of the arc through which
     * each pixel is moved. You get a more dramatic effect as the degrees move from 1 to 360.
     *
     * @link https://php.net/manual/en/gmagick.swirlimage.php
     *
     * @param float $degrees Define the tightness of the swirling effect.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function swirlimage($degrees) {}

    /**
     * Tiles a texture image over the image.
     *
     * @since 2.0.5RC1
     *
     * @param Gmagick $texture_wand The texture image.
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function textureimage($texture_wand) {}

    /**
     * Changes the value of the pixels according to their intensity compared to a threshold.
     *
     * The result is a high-contrast, two color image.
     *
     * @param float $threshold The threshold.
     * @param int   $channel   [optional] One or more of the Gmagick::CHANNEL_* constants.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function thresholdimage($threshold, $channel = Gmagick::CHANNEL_DEFAULT) {}

    /**
     * Changes the size of an image to the given dimensions and removes any associated profiles.
     *
     * The goal is to produce small low cost thumbnail images suited for display on the Web.
     * If TRUE is given as a third parameter then columns and rows parameters are used as maximums for each side.
     * Both sides will be scaled down until the match or are smaller than the parameter given for the side.
     *
     * @link https://php.net/manual/en/gmagick.thumbnailimage.php
     *
     * @param int  $width  Image width.
     * @param int  $height Image height.
     * @param bool $fit    [optional]
     * @param bool $legacy [optional] Added since 2.0.1RC2. Truncate the computed size instead of rounding it.
     *
     * @return Gmagick The Gmagick object on success.
     *
     * @throws GmagickException On error.
     */
    public function thumbnailimage($width, $height, $fit = false, $legacy = false) {}

    /**
     * Crops the image and then resizes it.
     *
     * @since 2.0.1RC2
     *
     * @param string $crop     The geometry of the area to keep (for example 100x100+10+10).
     * @param string $geometry The geometry of the final size (for example 50x50).
     *
     * @return Gmagick A new Gmagick object with the resulting image.
     *
     * @throws GmagickException On error.
     */
    public function transformimage($crop, $geometry) {}

    /**
     * Remove edges that are the background color from the image.
     *
     * @link https://php.net/manual/en/gmagick.trimimage.php
     *
     * @param float $fuzz By default target must match a particular pixel color exactly. However, in many cases two
     *                    colors may differ by a small amount. The fuzz member of image defines how much tolerance is
     *                    acceptable to consider two colors as the same. This parameter represents the variation on the
     *                    quantum range.
     *
     * @return Gmagick The Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function trimimage($fuzz) {}

    /**
     * Sharpens the image using an unsharp mask.
     *
     * @since 1.1.3RC1
     *
     * @param float $radius    The radius of the Gaussian, in pixels, not counting the center pixel.
     * @param float $sigma     The standard deviation of the Gaussian, in pixels.
     * @param float $amount    The fraction of the difference between the original and the blurred image that is added back.
     * @param float $threshold The minimum difference, as a fraction of the maximum value, needed to apply the change.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function unsharpmaskimage($radius, $sigma, $amount, $threshold) {}

    /**
     * Shifts the pixels of the image vertically along a sine wave.
     *
     * @since 2.0.1RC2
     *
     * @param float $amplitude The amplitude of the wave.
     * @param float $length    The length of the wave.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function waveimage($amplitude, $length) {}

    /**
     * Turns to white the pixels that are above a threshold, leaving the other ones unchanged.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $threshold The threshold color.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function whitethresholdimage($threshold) {}

    /**
     * Writes an image to the specified filename.
     *
     * Writes an image to the specified filename. If the filename parameter is NULL, the image is written to the
     * filename set by Gmagick::ReadImage() or Gmagick::SetImageFilename().
     *
     * This is an alias for writeimage().
     *
     * @link https://php.net/manual/en/gmagick.write.php
     *
     * @param string $filename   The image filename.
     * @param bool   $all_frames [optional]
     *
     * @return Gmagick The Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function write($filename, $all_frames = false) {}

    /**
     * Writes an image to the specified filename.
     *
     * Writes an image to the specified filename. If the filename parameter is NULL, the image is written to the
     * filename set by Gmagick::ReadImage() or Gmagick::SetImageFilename().
     *
     * @link https://php.net/manual/en/gmagick.writeimage.php
     *
     * @param string $filename   The image filename.
     * @param bool   $all_frames [optional]
     *
     * @return Gmagick The Gmagick object.
     *
     * @throws GmagickException On error.
     */
    public function writeimage($filename, $all_frames = false) {}

    /**
     * Writes the image to an open file.
     *
     * @since 2.0.1RC2
     *
     * @param resource    $filehandle The file handle.
     * @param string|null $format     [optional] The format to use instead of the one of the image.
     *
     * @return bool TRUE on success.
     *
     * @throws GmagickException On error.
     */
    public function writeimagefile($filehandle, $format = null) {}
}

/**
 * @link https://php.net/manual/en/class.gmagickdraw.php
 */
class GmagickDraw
{
    /**
     * Changes the current affine transformation matrix.
     *
     * @param array{sx: int|float, rx: int|float, ry: int|float, sy: int|float, tx: int|float, ty: int|float} $affine An array with the keys "sx", "rx", "ry", "sy", "tx" and "ty".
     *
     * @return bool TRUE on success.
     *
     * @throws Exception On error.
     */
    public function affine($affine) {}

    /**
     * Draws text on the image.
     *
     * @link https://php.net/manual/en/gmagickdraw.annotate.php
     *
     * @param float  $x    x ordinate to left of text.
     * @param float  $y    y ordinate to text baseline.
     * @param string $text text to draw.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function annotate($x, $y, $text) {}

    /**
     * Draws an arc falling within a specified bounding rectangle on the image.
     *
     * @link https://php.net/manual/en/gmagickdraw.arc.php
     *
     * @param float $sx starting x ordinate of bounding rectangle.
     * @param float $sy starting y ordinate of bounding rectangle.
     * @param float $ex ending x ordinate of bounding rectangle.
     * @param float $ey ending y ordinate of bounding rectangle.
     * @param float $sd starting degrees of rotation.
     * @param float $ed ending degrees of rotation.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function arc($sx, $sy, $ex, $ey, $sd, $ed) {}

    /**
     * Draws a bezier curve through a set of points on the image.
     *
     * @link https://php.net/manual/en/gmagickdraw.bezier.php
     *
     * @param array<array{x: int|float, y: int|float}> $coordinates Coordinates array.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function bezier(array $coordinates) {}

    /**
     * Draws a circle.
     *
     * @since 2.0.1RC2
     *
     * @param float $ox X coordinate of the center.
     * @param float $oy Y coordinate of the center.
     * @param float $px X coordinate of a point of the perimeter.
     * @param float $py Y coordinate of a point of the perimeter.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function circle($ox, $oy, $px, $py) {}

    /**
     * Paints with the current fill color, starting from the given position.
     *
     * @since 2.0.1RC2
     *
     * @param float $x            X coordinate of the starting position.
     * @param float $y            Y coordinate of the starting position.
     * @param int   $paint_method One of the Gmagick::PAINT_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function color($x, $y, $paint_method) {}

    /**
     * Adds a comment to the drawing commands.
     *
     * @since 2.0.1RC2
     *
     * @param string $comment The text of the comment.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function comment($comment) {}

    /**
     * Draws an ellipse on the image.
     *
     * @link https://php.net/manual/en/gmagickdraw.ellipse.php
     *
     * @param float $ox    origin x ordinate.
     * @param float $oy    origin y ordinate.
     * @param float $rx    radius in x.
     * @param float $ry    radius in y.
     * @param float $start starting rotation in degrees.
     * @param float $end   ending rotation in degrees.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function ellipse($ox, $oy, $rx, $ry, $start, $end) {}

    /**
     * Returns the identifier of the current clip path.
     *
     * @since 2.0.1RC2
     *
     * @return string|false The identifier of the clip path, or FALSE if there is none.
     */
    public function getclippath() {}

    /**
     * Returns the fill rule used by the clip path.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::FILLRULE_* constants.
     */
    public function getcliprule() {}

    /**
     * Returns the units of the clip path.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::PATHUNITS_* constants.
     */
    public function getclipunits() {}

    /**
     * Returns the fill color used for drawing filled objects.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfillcolor.php
     *
     * @return GmagickPixel The GmagickPixel fill color used for drawing filled objects.
     */
    #[Pure]
    public function getfillcolor() {}

    /**
     * Returns the opacity used when drawing.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfillopacity.php
     *
     * @return float The opacity used when drawing using the fill color or fill texture. Fully opaque is 1.0.
     */
    #[Pure]
    public function getfillopacity() {}

    /**
     * Returns the fill rule used when drawing polygons.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::FILLRULE_* constants.
     */
    public function getfillrule() {}

    /**
     * Returns a string specifying the font used when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfont.php
     *
     * @return string|false A string on success and false if no font is set.
     */
    #[Pure]
    public function getfont() {}

    /**
     * Returns the font family used when drawing text.
     *
     * @since 2.0.1RC2
     *
     * @return string|false The font family, or FALSE if it is not set.
     */
    public function getfontfamily() {}

    /**
     * Returns the font pointsize used when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfontsize.php
     *
     * @return float The font size associated with the current GmagickDraw object.
     */
    #[Pure]
    public function getfontsize() {}

    /**
     * Returns the font stretch used when drawing text.
     *
     * @since 2.0.1RC2
     *
     * @return int One of the Gmagick::STRETCH_* constants.
     */
    public function getfontstretch() {}

    /**
     * Returns the font style used when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfontstyle.php
     *
     * @return int The font style constant (STYLE_) associated with the GmagickDraw object or 0 if no style is set.
     */
    #[Pure]
    public function getfontstyle() {}

    /**
     * Returns the font weight used when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.getfontweight.php
     *
     * @return int An int on success and 0 if no weight is set.
     */
    #[Pure]
    public function getfontweight() {}

    /**
     * Returns the gravity used when drawing text.
     *
     * @return int One of the Gmagick::GRAVITY_* constants.
     */
    public function getgravity() {}

    /**
     * Returns whether the outlines are antialiased.
     *
     * @since 1.1.5RC1
     *
     * @return bool TRUE if the outlines are antialiased.
     */
    public function getstrokeantialias() {}

    /**
     * Returns the color used for stroking object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.getstrokecolor.php
     *
     * @return GmagickPixel Returns an GmagickPixel object which describes the color.
     */
    #[Pure]
    public function getstrokecolor() {}

    /**
     * Returns the pattern of dashes and gaps used for the outlines.
     *
     * @since 1.1.6RC1
     *
     * @return float[] The lengths of the dashes and of the gaps, as floats.
     */
    public function getstrokedasharray() {}

    /**
     * Returns the offset into the dash pattern where the dashes start.
     *
     * @since 1.1.5RC1
     *
     * @return float The offset.
     */
    public function getstrokedashoffset() {}

    /**
     * Returns the shape used at the ends of the open paths.
     *
     * @since 1.1.5RC1
     *
     * @return int One of the Gmagick::LINECAP_* constants.
     */
    public function getstrokelinecap() {}

    /**
     * Returns the shape used at the corners of the paths.
     *
     * @since 1.1.5RC1
     *
     * @return int One of the Gmagick::LINEJOIN_* constants.
     */
    public function getstrokelinejoin() {}

    /**
     * Returns the miter limit.
     *
     * @since 1.1.5RC1
     *
     * @return int The miter limit.
     */
    public function getstrokemiterlimit() {}

    /**
     * Returns the opacity of stroked object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.getstrokeopacity.php
     *
     * @return float Returns a float describing the opacity.
     */
    #[Pure]
    public function getstrokeopacity() {}

    /**
     * Returns the width of the stroke used to draw object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.getstrokewidth.php
     *
     * @return float Returns a float describing the stroke width.
     */
    #[Pure]
    public function getstrokewidth() {}

    /**
     * Returns whether the text is antialiased.
     *
     * @since 2.0.1RC2
     *
     * @return bool TRUE if the text is antialiased.
     */
    public function gettextantialias() {}

    /**
     * Returns the decoration applied when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.gettextdecoration.php
     *
     * @return int Returns one of the DECORATION_ constants and 0 if no decoration is set.
     */
    #[Pure]
    public function gettextdecoration() {}

    /**
     * Returns the code set used for text annotations.
     *
     * @link https://php.net/manual/en/gmagickdraw.gettextencoding.php
     *
     * @return string|false Returns a string specifying the code set or false if text encoding is not set.
     */
    #[Pure]
    public function gettextencoding() {}

    /**
     * Returns the color of the background of the text.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickPixel The color.
     *
     * @throws Exception On error.
     */
    public function gettextundercolor() {}

    /**
     * Draws a line on the image using the current stroke color, stroke opacity, and stroke width.
     *
     * @link https://php.net/manual/en/gmagickdraw.line.php
     *
     * @param float $sx starting x ordinate.
     * @param float $sy starting y ordinate.
     * @param float $ex ending x ordinate.
     * @param float $ey ending y ordinate.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function line($sx, $sy, $ex, $ey) {}

    /**
     * Closes the current subpath with a straight line to its starting point.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathclose() {}

    /**
     * Adds a cubic Bezier curve to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the first control point.
     * @param float $y1 Y coordinate of the first control point.
     * @param float $x2 X coordinate of the second control point.
     * @param float $y2 Y coordinate of the second control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetoabsolute($x1, $y1, $x2, $y2, $x, $y) {}

    /**
     * Adds a quadratic Bezier curve to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the control point.
     * @param float $y1 Y coordinate of the control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetoquadraticbezierabsolute($x1, $y1, $x, $y) {}

    /**
     * Adds a quadratic Bezier curve to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the control point.
     * @param float $y1 Y coordinate of the control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetoquadraticbezierrelative($x1, $y1, $x, $y) {}

    /**
     * Adds a quadratic Bezier curve to the path, using absolute coordinates.
     *
     * The control point is the reflection of the one of the previous curve.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetoquadraticbeziersmoothabsolute($x, $y) {}

    /**
     * Adds a quadratic Bezier curve to the path, using coordinates relative to the current point.
     *
     * The control point is the reflection of the one of the previous curve.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetoquadraticbeziersmoothrelative($x, $y) {}

    /**
     * Adds a cubic Bezier curve to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the first control point.
     * @param float $y1 Y coordinate of the first control point.
     * @param float $x2 X coordinate of the second control point.
     * @param float $y2 Y coordinate of the second control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetorelative($x1, $y1, $x2, $y2, $x, $y) {}

    /**
     * Adds a cubic Bezier curve to the path, using absolute coordinates.
     *
     * The first control point is the reflection of the second one of the previous curve.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the second control point.
     * @param float $y1 Y coordinate of the second control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetosmoothabsolute($x1, $y1, $x, $y) {}

    /**
     * Adds a cubic Bezier curve to the path, using coordinates relative to the current point.
     *
     * The first control point is the reflection of the second one of the previous curve.
     *
     * @since 2.0.1RC2
     *
     * @param float $x1 X coordinate of the second control point.
     * @param float $y1 Y coordinate of the second control point.
     * @param float $x  X coordinate of the end point.
     * @param float $y  Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathcurvetosmoothrelative($x1, $y1, $x, $y) {}

    /**
     * Adds an elliptical arc to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $rx              Horizontal radius of the ellipse.
     * @param float $ry              Vertical radius of the ellipse.
     * @param float $x_axis_rotation Rotation of the ellipse, in degrees.
     * @param bool  $large_arc_flag  Whether to draw the larger of the two possible arcs.
     * @param bool  $sweep_flag      Whether to draw the arc clockwise.
     * @param float $x               X coordinate of the end point.
     * @param float $y               Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathellipticarcabsolute($rx, $ry, $x_axis_rotation, $large_arc_flag, $sweep_flag, $x, $y) {}

    /**
     * Adds an elliptical arc to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $rx              Horizontal radius of the ellipse.
     * @param float $ry              Vertical radius of the ellipse.
     * @param float $x_axis_rotation Rotation of the ellipse, in degrees.
     * @param bool  $large_arc_flag  Whether to draw the larger of the two possible arcs.
     * @param bool  $sweep_flag      Whether to draw the arc clockwise.
     * @param float $x               X coordinate of the end point.
     * @param float $y               Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathellipticarcrelative($rx, $ry, $x_axis_rotation, $large_arc_flag, $sweep_flag, $x, $y) {}

    /**
     * Ends the current path.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathfinish() {}

    /**
     * Adds a line to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetoabsolute($x, $y) {}

    /**
     * Adds a horizontal line to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetohorizontalabsolute($x) {}

    /**
     * Adds a horizontal line to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetohorizontalrelative($x) {}

    /**
     * Adds a line to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the end point.
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetorelative($x, $y) {}

    /**
     * Adds a vertical line to the path, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetoverticalabsolute($y) {}

    /**
     * Adds a vertical line to the path, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $y Y coordinate of the end point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathlinetoverticalrelative($y) {}

    /**
     * Starts a new subpath at the given point, using absolute coordinates.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the point.
     * @param float $y Y coordinate of the point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathmovetoabsolute($x, $y) {}

    /**
     * Starts a new subpath at the given point, using coordinates relative to the current point.
     *
     * @since 2.0.1RC2
     *
     * @param float $x X coordinate of the point.
     * @param float $y Y coordinate of the point.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathmovetorelative($x, $y) {}

    /**
     * Starts a new path.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pathstart() {}

    /**
     * Draws a point using the current stroke color and stroke thickness at the specified coordinates.
     *
     * @link https://php.net/manual/en/gmagickdraw.point.php
     *
     * @param float $x target x coordinate.
     * @param float $y target y coordinate.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function point($x, $y) {}

    /**
     * Draws a polygon using the current stroke, stroke width, and fill color or texture, using the specified array of coordinates.
     *
     * @link https://php.net/manual/en/gmagickdraw.polygon.php
     *
     * @param array<array{x: int|float, y: int|float}> $coordinates The array of coordinates.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function polygon(array $coordinates) {}

    /**
     * Draws a polyline using the current stroke, stroke width, and fill color or texture, using the specified array of coordinates.
     *
     * @link https://php.net/manual/en/gmagickdraw.polyline.php
     *
     * @param array<array{x: int|float, y: int|float}> $coordinates The array of coordinates.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function polyline(array $coordinates) {}

    /**
     * Ends the definition of a clip path.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function popclippath() {}

    /**
     * Ends the definition of named elements.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function popdefs() {}

    /**
     * Restores the graphic context saved by the last call to pushGraphicContext().
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function popGraphicContext() {}

    /**
     * Ends the definition of a pattern.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function poppattern() {}

    /**
     * Starts the definition of a clip path.
     *
     * @since 2.0.1RC2
     *
     * @param string $clip_mask_id The identifier of the clip path.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pushclippath($clip_mask_id) {}

    /**
     * Starts the definition of named elements, like clip paths and patterns.
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pushdefs() {}

    /**
     * Saves a copy of the current graphic context.
     *
     * The following changes can be discarded with popGraphicContext().
     *
     * @since 2.0.1RC2
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pushGraphicContext() {}

    /**
     * Starts the definition of a pattern.
     *
     * @since 2.0.1RC2
     *
     * @param string $pattern_id The identifier of the pattern.
     * @param float  $x          X coordinate of the top left corner.
     * @param float  $y          Y coordinate of the top left corner.
     * @param float  $width      The width of the pattern.
     * @param float  $height     The height of the pattern.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function pushpattern($pattern_id, $x, $y, $width, $height) {}

    /**
     * Draws a rectangle given two coordinates and using the current stroke, stroke width, and fill settings.
     *
     * @link https://php.net/manual/en/gmagickdraw.rectangle.php
     *
     * @param float $x1 x ordinate of first coordinate.
     * @param float $y1 y ordinate of first coordinate.
     * @param float $x2 x ordinate of second coordinate.
     * @param float $y2 y ordinate of second coordinate.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function rectangle($x1, $y1, $x2, $y2) {}

    /**
     * Applies the specified rotation to the current coordinate space.
     *
     * @link https://php.net/manual/en/gmagickdraw.rotate.php
     *
     * @param float $degrees degrees of rotation.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function rotate($degrees) {}

    /**
     * Draws a rounded rectangle given two coordinates, x and y corner radiuses and using the current stroke, stroke width, and fill settings.
     *
     * @link https://php.net/manual/en/gmagickdraw.roundrectangle.php
     *
     * @param float $x1 x ordinate of first coordinate.
     * @param float $y1 y ordinate of first coordinate.
     * @param float $x2 x ordinate of second coordinate.
     * @param float $y2 y ordinate of second coordinate.
     * @param float $rx radius of corner in horizontal direction.
     * @param float $ry radius of corner in vertical direction.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function roundrectangle($x1, $y1, $x2, $y2, $rx, $ry) {}

    /**
     * Adjusts the scaling factor to apply in the horizontal and vertical directions to the current coordinate space.
     *
     * @link https://php.net/manual/en/gmagickdraw.scale.php
     *
     * @param float $x horizontal scale factor.
     * @param float $y vertical scale factor.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function scale($x, $y) {}

    /**
     * Sets the clip path to use.
     *
     * @since 2.0.1RC2
     *
     * @param string $clip_mask The identifier of the clip path.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setclippath($clip_mask) {}

    /**
     * Sets the fill rule used by the clip path.
     *
     * @since 2.0.1RC2
     *
     * @param int $fill_rule One of the Gmagick::FILLRULE_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setcliprule($fill_rule) {}

    /**
     * Sets the units of the clip path.
     *
     * @since 2.0.1RC2
     *
     * @param int $clip_units One of the Gmagick::PATHUNITS_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setclipunits($clip_units) {}

    /**
     * Sets the fill color to be used for drawing filled objects.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfillcolor.php
     *
     * @param GmagickPixel|string $color GmagickPixel indicating color to use for filling.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfillcolor($color) {}

    /**
     * Sets the opacity to use when drawing using the fill color or fill texture. Setting it to 1.0 will make fill full opaque.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfillopacity.php
     *
     * @param float $fill_opacity The fill opacity.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfillopacity($fill_opacity) {}

    /**
     * Sets the pattern used to fill the shapes.
     *
     * @since 2.0.1RC2
     *
     * @param string $fill_url The identifier of the pattern, preceded by # (for example #my_pattern).
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfillpatternurl($fill_url) {}

    /**
     * Sets the fill rule used when drawing polygons.
     *
     * @since 2.0.1RC2
     *
     * @param int $fill_rule One of the Gmagick::FILLRULE_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfillrule($fill_rule) {}

    /**
     * Sets the fully-specified font to use when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfont.php
     *
     * @param string $font The font name.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfont($font) {}

    /**
     * Sets the font family used when drawing text.
     *
     * @since 2.0.1RC2
     *
     * @param string $font_family The font family.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     *
     * @throws Exception On error.
     */
    public function setfontfamily($font_family) {}

    /**
     * Sets the font pointsize to use when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfontsize.php
     *
     * @param float $pointsize The text pointsize.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfontsize($pointsize) {}

    /**
     * Sets the font stretch used when drawing text.
     *
     * @since 2.0.1RC2
     *
     * @param int $font_stretch One of the Gmagick::STRETCH_* constants.
     *
     * @return bool TRUE on success.
     */
    public function setfontstretch($font_stretch) {}

    /**
     * Sets the font style to use when annotating with text.
     *
     * The AnyStyle enumeration acts as a wild-card "don't care" option.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfontstyle.php
     *
     * @param int $style The font style (NormalStyle, ItalicStyle, ObliqueStyle, AnyStyle).
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfontstyle($style) {}

    /**
     * Sets the font weight to use when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.setfontweight.php
     *
     * @param int $weight The font weight (valid range 100-900).
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setfontweight($weight) {}

    /**
     * Sets the gravity used when drawing text.
     *
     * @param int $gravity One of the Gmagick::GRAVITY_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setgravity($gravity) {}

    /**
     * Sets whether the outlines are antialiased.
     *
     * @since 1.1.5RC1
     *
     * @param bool $antialias TRUE to antialias the outlines.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokeantialias($antialias) {}

    /**
     * Sets the color used for stroking object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.setstrokecolor.php
     *
     * @param GmagickPixel|string $color GmagickPixel representing the color for the stroke.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokecolor($color) {}

    /**
     * Sets the pattern of dashes and gaps used for the outlines.
     *
     * @since 1.1.6RC1
     *
     * @param array<int|float> $dash_array The lengths of the dashes and of the gaps.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     *
     * @throws Exception On error.
     */
    public function setstrokedasharray($dash_array) {}

    /**
     * Sets the offset into the dash pattern where the dashes start.
     *
     * @since 1.1.5RC1
     *
     * @param float $offset The offset.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokedashoffset($offset) {}

    /**
     * Sets the shape used at the ends of the open paths.
     *
     * @since 1.1.5RC1
     *
     * @param int $linecap One of the Gmagick::LINECAP_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokelinecap($linecap) {}

    /**
     * Sets the shape used at the corners of the paths.
     *
     * @since 1.1.5RC1
     *
     * @param int $linejoin One of the Gmagick::LINEJOIN_* constants.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokelinejoin($linejoin) {}

    /**
     * Sets the miter limit.
     *
     * @since 1.1.5RC1
     *
     * @param int $miterlimit The miter limit.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokemiterlimit($miterlimit) {}

    /**
     * Specifies the opacity of stroked object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.setstrokeopacity.php
     *
     * @param float $stroke_opacity Stroke opacity. The value 1.0 is opaque.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokeopacity($stroke_opacity) {}

    /**
     * Sets the pattern used for the outlines.
     *
     * @since 2.0.1RC2
     *
     * @param string $stroke_url The identifier of the pattern, preceded by # (for example #my_pattern).
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokepatternurl($stroke_url) {}

    /**
     * Sets the width of the stroke used to draw object outlines.
     *
     * @link https://php.net/manual/en/gmagickdraw.setstrokewidth.php
     *
     * @param float $width The stroke width.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setstrokewidth($width) {}

    /**
     * Sets whether the text is antialiased.
     *
     * @since 2.0.1RC2
     *
     * @param bool $anti_alias TRUE to antialias the text.
     *
     * @return bool TRUE on success.
     */
    public function settextantialias($anti_alias) {}

    /**
     * Specifies a decoration to be applied when annotating with text.
     *
     * @link https://php.net/manual/en/gmagickdraw.settextdecoration.php
     *
     * @param int $decoration The text decoration.
     *                        One of NoDecoration, UnderlineDecoration, OverlineDecoration, or LineThroughDecoration.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function settextdecoration($decoration) {}

    /**
     * Specifies the code set to use for text annotations.
     *
     * The only character encoding which may be specified at this time is "UTF-8" for representing Unicode as a
     * sequence of bytes. Specify an empty string to set text encoding to the system's default. Successful text
     * annotation using Unicode may require fonts designed to support Unicode.
     *
     * @link https://php.net/manual/en/gmagickdraw.settextencoding.php
     *
     * @param string $encoding The text encoding.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function settextencoding($encoding) {}

    /**
     * Sets the color of the background of the text.
     *
     * @since 2.0.1RC2
     *
     * @param GmagickPixel|string $color The color.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function settextundercolor($color) {}

    /**
     * Sets the size of the drawing area.
     *
     * @since 2.0.1RC2
     *
     * @param int $x1 X coordinate of the left edge.
     * @param int $y1 Y coordinate of the top edge.
     * @param int $x2 X coordinate of the right edge.
     * @param int $y2 Y coordinate of the bottom edge.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function setviewbox($x1, $y1, $x2, $y2) {}

    /**
     * Skews the coordinate system horizontally.
     *
     * @since 2.0.1RC2
     *
     * @param float $degrees The angle, in degrees.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function skewx($degrees) {}

    /**
     * Skews the coordinate system vertically.
     *
     * @since 2.0.1RC2
     *
     * @param float $degrees The angle, in degrees.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function skewy($degrees) {}

    /**
     * Moves the origin of the coordinate system.
     *
     * @since 2.0.1RC2
     *
     * @param float $x The horizontal distance.
     * @param float $y The vertical distance.
     *
     * @return GmagickDraw The GmagickDraw object on success.
     */
    public function translate($x, $y) {}
}

final class GmagickException extends \Exception {}

/**
 * @link https://php.net/manual/en/class.gmagickpixel.php
 */
class GmagickPixel
{
    /**
     * The GmagickPixel constructor.
     *
     * If a color is specified, the object is constructed and then initialised with that color before being returned.
     *
     * @link https://php.net/manual/en/gmagickpixel.construct.php
     *
     * @param string|null $color [optional] The optional color string to use as the initial value of this object.
     */
    public function __construct($color = null) {}

    /**
     * Returns the color described by the GmagickPixel object.
     *
     * If the color has an opacity channel set, this is provided as a fourth value in the list.
     *
     * @link https://php.net/manual/en/gmagickpixel.getcolor.php
     *
     * @param bool $as_array        [optional] True to indicate return of array instead of string.
     * @param bool $normalize_array [optional] Normalize the color values.
     *
     * @return array{r: int|float, g: int|float, b: int|float}|string A string or array of channel values, each normalized if TRUE is given as param.
     *
     * @throws GmagickPixelException On error.
     */
    #[Pure]
    public function getcolor($as_array = false, $normalize_array = false) {}

    /**
     * Returns the color count associated with this color.
     *
     * @link https://php.net/manual/en/gmagickpixel.getcolorcount.php
     *
     * @return int The color count as an integer.
     *
     * @throws GmagickPixelException On failure.
     */
    #[Pure]
    public function getcolorcount() {}

    /**
     * Gets the normalized value of the provided color channel.
     *
     * @link https://php.net/manual/en/gmagickpixel.getcolorvalue.php
     *
     * @param int $color The channel to check, specified as one of the Gmagick channel constants.
     *
     * @return float The value of the color channel specified, as a floating-point number between 0 and 1.
     *
     * @throws GmagickPixelException On error.
     */
    #[Pure]
    public function getcolorvalue($color) {}

    /**
     * Returns the value of a channel of the color, as a quantum.
     *
     * @since 2.0.2RC1
     *
     * @param int $color One of the Gmagick::COLOR_* constants.
     *
     * @return int The value of the channel.
     *
     * @throws GmagickPixelException On error.
     */
    public function getcolorvaluequantum($color) {}

    /**
     * Sets the color.
     *
     * Sets the color described by the GmagickPixel object,
     * with a string (e.g. "blue", "#0000ff", "rgb(0,0,255)", "cmyk(100,100,100,10)", etc.).
     *
     * @link https://php.net/manual/en/gmagickpixel.setcolor.php
     *
     * @param string $color The color definition to use in order to initialise the GmagickPixel object.
     *
     * @return GmagickPixel The GmagickPixel object on success.
     */
    public function setcolor($color) {}

    /**
     * Sets the color count associated with the color.
     *
     * @since 2.0.2RC2
     *
     * @param int $color_count The number of pixels with this color.
     *
     * @return GmagickPixel The GmagickPixel object on success.
     */
    public function setcolorcount($color_count) {}

    /**
     * Sets the normalized value of one of the channels.
     *
     * Sets the value of the specified channel of this object to the provided value, which should be between 0 and 1.
     * This function can be used to provide an opacity channel to a GmagickPixel object.
     *
     * @link https://php.net/manual/en/gmagickpixel.setcolorvalue.php
     *
     * @param int   $color One of the Gmagick channel color constants.
     * @param float $value The value to set this channel to, ranging from 0 to 1.
     *
     * @return GmagickPixel The GmagickPixel object on success.
     */
    public function setcolorvalue($color, $value) {}

    /**
     * Sets the value of a channel of the color, as a quantum.
     *
     * @since 2.0.2RC1
     *
     * @param int   $color One of the Gmagick::COLOR_* constants.
     * @param float $value The value of the channel.
     *
     * @return GmagickPixel The GmagickPixel object on success.
     *
     * @throws GmagickPixelException On error.
     */
    public function setcolorvaluequantum($color, $value) {}
}

final class GmagickPixelException extends \Exception {}
