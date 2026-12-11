<?php

namespace Tests\Unit;

use App\Domain\Pond\AquaculturePond;
use App\Domain\Pond\BrackishPond;
use App\Domain\Pond\FreshwaterPond;
use App\Domain\Pond\PondFactory;
use App\Domain\Water\WaterEvaluation;
use App\Domain\Water\WaterReading;
use App\Exceptions\InvalidPondDataException;
use App\Interfaces\WaterQualityInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class PondPolymorphismTest extends TestCase
{
    public function test_aquaculture_pond_adalah_abstract_class(): void
    {
        $this->assertTrue((new ReflectionClass(AquaculturePond::class))->isAbstract());
    }

    public function test_factory_menghasilkan_child_class_sesuai_jenis(): void
    {
        $tawar = PondFactory::make('air_tawar', 'k-1', 'Kolam 1', 100, 1.5);
        $payau = PondFactory::make('air_payau', 't-1', 'Tambak 1', 100, 1.5);

        $this->assertInstanceOf(FreshwaterPond::class, $tawar);
        $this->assertInstanceOf(BrackishPond::class, $payau);
        $this->assertInstanceOf(AquaculturePond::class, $tawar);
        $this->assertInstanceOf(WaterQualityInterface::class, $payau);
        $this->assertSame('K-1', $tawar->getKode());
    }

    public function test_polymorphism_kapasitas_berbeda_untuk_volume_sama(): void
    {
        $tawar = PondFactory::make('air_tawar', 'K1', 'A', 100, 1);
        $payau = PondFactory::make('air_payau', 'T1', 'B', 100, 1);

        $this->assertSame(100.0, $tawar->volumeM3());
        $this->assertSame(5000, $tawar->kapasitasMaksimalEkor());
        $this->assertSame(8000, $payau->kapasitasMaksimalEkor());
    }

    public function test_baku_mutu_berbeda_menghasilkan_status_berbeda(): void
    {
        $tawar = PondFactory::make('air_tawar', 'K1', 'A', 100, 1);
        $payau = PondFactory::make('air_payau', 'T1', 'B', 100, 1);

        // pH 7.2 normal untuk air tawar, tetapi di bawah baku mutu air payau (7.5-8.5).
        $reading = new WaterReading(7.2, 29.0, 5.5, 0.03, 20.0);

        $this->assertSame(WaterEvaluation::BAIK, $tawar->evaluate(new WaterReading(7.2, 29.0, 5.5, 0.03, 1.0))->status());
        $this->assertSame(WaterEvaluation::WASPADA, $payau->evaluate($reading)->status());
    }

    public function test_nilai_kritis_menghasilkan_status_buruk(): void
    {
        $tawar = PondFactory::make('air_tawar', 'K1', 'A', 100, 1);
        $hasil = $tawar->evaluate(new WaterReading(7.0, 29.0, 1.5, 0.03));

        $this->assertSame(WaterEvaluation::BURUK, $hasil->status());
        $this->assertNotEmpty($hasil->masalah());
    }

    public function test_encapsulation_menolak_nilai_tidak_valid(): void
    {
        $this->expectException(InvalidPondDataException::class);

        new FreshwaterPond('K1', 'A', -5, 1);
    }

    public function test_setter_memvalidasi_perubahan_property(): void
    {
        $pond = new FreshwaterPond('K1', 'A', 100, 1);
        $pond->setLuasM2(200);

        $this->assertSame(200.0, $pond->getLuasM2());

        $this->expectException(InvalidPondDataException::class);
        $pond->setNama('   ');
    }

    public function test_constructor_dan_destructor_mengubah_penghitung_instansi(): void
    {
        $awal = AquaculturePond::jumlahInstansiAktif();

        $pond = new BrackishPond('T9', 'Sementara', 10, 1);
        $this->assertSame($awal + 1, AquaculturePond::jumlahInstansiAktif());

        unset($pond);
        $this->assertSame($awal, AquaculturePond::jumlahInstansiAktif());
    }

    public function test_jenis_kolam_tidak_dikenal_ditolak_factory(): void
    {
        $this->expectException(InvalidPondDataException::class);

        PondFactory::make('air_laut', 'X', 'X', 1, 1);
    }
}
