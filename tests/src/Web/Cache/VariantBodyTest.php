<?php

namespace Woof\Web\Cache;

use PHPUnit\Framework\TestCase;
use TestHelper;

/**
 * VariantBody のテストです。
 *
 * このテストクラスでは、テスト時に物理ファイルの入出力を行うため
 * setUp() 内でテスト用の一時ディレクトリのクリーニングとテストデータのコピーを行います。
 *
 * @coversDefaultClass Woof\Web\Cache\VariantBody
 */
class VariantBodyTest extends TestCase
{
    /**
     * テスト用の一時ディレクトリのパスです。
     *
     * @var string
     */
    private $tmpdir;

    /**
     * テスト用の一時ディレクトリの準備を行います。
     */
    protected function setUp(): void
    {
        $datadir = TEST_DATA_DIR . "/Web/Cache/VariantBody";
        $tmpdir  = "{$datadir}/tmp";
        TestHelper::cleanDirectory($tmpdir);

        $this->tmpdir = $tmpdir;
    }

    /**
     * 各プロパティの getter が正しく値を返すことを確認します。
     *
     * @covers ::__construct
     * @covers ::getOutput
     * @covers ::getContentType
     * @covers ::getContentLength
     */
    public function testProperties(): void
    {
        $id        = "test1234";
        $content   = "dummy stream content";
        $mtime     = 1600000000;
        $container = new FileVariantContainer($this->tmpdir);
        $container->save($id, $content);
        $variant   = new Variant($id, strlen($content), $mtime);
        $obj       = new VariantBody($container, $variant, "text/plain");

        $this->assertSame($content, $obj->getOutput());
        $this->assertSame("text/plain", $obj->getContentType());
        $this->assertSame(strlen($content), $obj->getContentLength());
    }

    /**
     * sendOutput() 実行時にコンテナの sendOutput() に処理が委譲され、
     * キャッシュされたコンテンツが直接出力されることを確認します。
     *
     * @covers ::sendOutput
     */
    public function testSendOutput(): void
    {
        $id        = "test1234";
        $content   = "dummy stream content";
        $mtime     = 1600000000;
        $container = new FileVariantContainer($this->tmpdir);
        $container->save($id, $content);
        $variant   = new Variant($id, strlen($content), $mtime);
        $obj       = new VariantBody($container, $variant, "text/plain");

        // sendOutput() によってコンテンツが標準出力に送信されるかを検証します
        ob_start();
        $result = $obj->sendOutput();
        $output = ob_get_clean();
        $this->assertTrue($result);
        $this->assertSame($content, $output);
    }
}
