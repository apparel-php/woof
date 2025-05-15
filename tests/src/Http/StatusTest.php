<?php

namespace Woof\Http;

use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass Woof\Http\Status
 */
class StatusTest extends TestCase
{
    /**
     * ステータスラインが正しくフォーマットされることを確認します。
     *
     * @covers ::__construct
     * @covers ::format
     */
    public function testFormat(): void
    {
        $obj = new Status("500", "Internal Server Error");
        $this->assertSame("HTTP/1.1 500 Internal Server Error", $obj->format());
    }

    /**
     * 200 OK をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::getOK
     * @covers ::<private>
     */
    public function testGetOK(): void
    {
        $obj1 = Status::getOK();
        $obj2 = Status::getOK();
        $this->assertEquals(new Status("200", "OK"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 301 Moved Permanently をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get301
     * @covers ::<private>
     */
    public function testGet301(): void
    {
        $obj1 = Status::get301();
        $obj2 = Status::get301();
        $this->assertEquals(new Status("301", "Moved Permanently"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 302 Found をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get302
     * @covers ::<private>
     */
    public function testGet302(): void
    {
        $obj1 = Status::get302();
        $obj2 = Status::get302();
        $this->assertEquals(new Status("302", "Found"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 304 Not Modified をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get304
     * @covers ::<private>
     */
    public function testGet304(): void
    {
        $obj1 = Status::get304();
        $obj2 = Status::get304();
        $this->assertEquals(new Status("304", "Not Modified"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 400 Bad Request をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get400
     * @covers ::<private>
     */
    public function testGet400(): void
    {
        $obj1 = Status::get400();
        $obj2 = Status::get400();
        $this->assertEquals(new Status("400", "Bad Request"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 401 Unauthorized をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get401
     * @covers ::<private>
     */
    public function testGet401(): void
    {
        $obj1 = Status::get401();
        $obj2 = Status::get401();
        $this->assertEquals(new Status("401", "Unauthorized"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 403 Forbidden をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get403
     * @covers ::<private>
     */
    public function testGet403(): void
    {
        $obj1 = Status::get403();
        $obj2 = Status::get403();
        $this->assertEquals(new Status("403", "Forbidden"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 404 File Not Found をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get404
     * @covers ::<private>
     */
    public function testGet404(): void
    {
        $obj1 = Status::get404();
        $obj2 = Status::get404();
        $this->assertEquals(new Status("404", "File Not Found"), $obj1);
        $this->assertSame($obj1, $obj2);
    }

    /**
     * 500 Internal Server Error をあらわす共有の Status オブジェクトが正しく取得できることを確認します。
     *
     * @covers ::get500
     * @covers ::<private>
     */
    public function testGet500(): void
    {
        $obj1 = Status::get500();
        $obj2 = Status::get500();
        $this->assertEquals(new Status("500", "Internal Server Error"), $obj1);
        $this->assertSame($obj1, $obj2);
    }
}
