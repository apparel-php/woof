<?php

namespace Woof\Web\Cache;

use Woof\Http\Response\Body;

/**
 * キャッシュされたバリアントをレスポンスボディとして送信するための Body 実装です。
 *
 * VariantContainer の sendOutput() を呼び出すことで、
 * メモリを節約しつつ効率的にキャッシュコンテンツをストリーム出力します。
 */
class VariantBody implements Body
{
    /**
     * このバリアントの送信に利用する VariantContainer です。
     *
     * @var VariantContainer
     */
    private $container;

    /**
     * 送信対象のバリアントです。
     *
     * @var Variant
     */
    private $variant;

    /**
     * このバリアントの Content-Type です。
     *
     * @var string
     */
    private $contentType;

    /**
     * コンテナ, バリアント, Content-Type を指定してインスタンスを生成します。
     *
     * @param VariantContainer $container バリアントの操作を行うコンテナ
     * @param Variant $variant 送信対象のバリアントオブジェクト
     * @param string $contentType 出力する Content-Type の値
     */
    public function __construct(VariantContainer $container, Variant $variant, string $contentType)
    {
        $this->container   = $container;
        $this->variant     = $variant;
        $this->contentType = $contentType;
    }

    /**
     * キャッシュされたコンテンツを文字列として取得します。
     *
     * @return string コンテンツの文字列
     */
    public function getOutput(): string
    {
        return $this->container->getContent($this->variant->getId());
    }

    /**
     * VariantContainer を使用して、キャッシュされたコンテンツを直接クライアントに送信 (出力) します。
     *
     * @return bool 送信に成功した場合は true
     */
    public function sendOutput(): bool
    {
        return $this->container->sendOutput($this->variant->getId());
    }

    /**
     * 設定された Content-Type の値を返します。
     *
     * @return string Content-Type の値
     */
    public function getContentType(): string
    {
        return $this->contentType;
    }

    /**
     * コンテンツのサイズ (バイト数) を返します。
     *
     * @return int バイト数
     */
    public function getContentLength(): int
    {
        return $this->variant->getSize();
    }
}
