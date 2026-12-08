<?php

use App\Libraries\PaymentProof;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PaymentProofTest extends CIUnitTestCase
{
    public function testResolveRejectsUntrustedFileNames(): void
    {
        $paymentProof = new PaymentProof();

        $this->assertNull($paymentProof->resolve('../private.pdf'));
        $this->assertNull($paymentProof->resolve(str_repeat('a', 32) . '.svg'));
    }

    public function testOnlySupportedProofFormatsHaveMimeTypes(): void
    {
        $paymentProof = new PaymentProof();

        $this->assertSame('image/jpeg', $paymentProof->mimeType('proof.jpg'));
        $this->assertSame('image/png', $paymentProof->mimeType('proof.png'));
        $this->assertSame('application/pdf', $paymentProof->mimeType('proof.pdf'));

        $this->expectException(\RuntimeException::class);
        $paymentProof->mimeType('proof.svg');
    }
}
