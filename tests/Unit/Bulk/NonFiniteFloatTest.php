<?php

namespace Tests\Unit\Bulk;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\App\Models\User;
use Tests\TestCaseWrapper;

/**
 * A non-finite float (`INF`, `-INF`, `NAN`) is written as `Model::save()` writes it.
 *
 * Regression test. Every float was inlined into the statement as `(string) $value`, which
 * gives `INF` or `NAN` for a non-finite one. The database reads that as an identifier, not as
 * a number: the statement failed with an unknown column, or, when the table had a column of
 * that name, silently wrote the value of that column instead. Now a non-finite float is bound
 * like Eloquent binds it, so the outcome is the one of `Model::save()` on every database:
 * stored where the database accepts it (PostgreSQL), rejected where it does not (MySQL).
 *
 * @internal
 */
final class NonFiniteFloatTest extends TestCaseWrapper
{
    /**
     * A created row gets the value which `Model::save()` gives.
     *
     * @param float $value
     *
     * @return void
     */
    #[DataProvider('valuesDataProvider')]
    public function testCreate(float $value): void
    {
        // arrange
        $eloquent = User::factory()->make(['balance' => $value]);
        $bulk = User::factory()->make(['balance' => $value]);

        // act
        $expected = $this->outcome(fn () => $eloquent->save(), $eloquent->email);
        $actual = $this->outcome(fn () => User::query()->bulk()->create([$bulk]), $bulk->email);

        // assert
        self::assertSame($expected, $actual);
    }

    /**
     * An updated row gets the value which `Model::save()` gives.
     *
     * @param float $value
     *
     * @return void
     */
    #[DataProvider('infinitiesDataProvider')]
    public function testUpdate(float $value): void
    {
        // arrange
        $eloquent = User::factory()->create(['balance' => 1.5]);
        $bulk = User::factory()->create(['balance' => 1.5]);
        $eloquent->balance = $value;
        $bulk->balance = $value;

        // act
        $expected = $this->outcome(fn () => $eloquent->save(), $eloquent->email);
        $actual = $this->outcome(fn () => User::query()->bulk()->update([$bulk]), $bulk->email);

        // assert
        self::assertSame($expected, $actual);
    }

    /**
     * The non-finite floats.
     *
     * @return array<string, array{float}>
     */
    public static function valuesDataProvider(): array
    {
        return [
            'INF' => [INF],
            '-INF' => [-INF],
            'NAN' => [NAN],
        ];
    }

    /**
     * The infinities.
     *
     * `NAN` is left out of the update: Eloquent itself fails on it, because its dirty check
     * turns the value into a string, which PHP 8.5 refuses for `NAN`.
     *
     * @return array<string, array{float}>
     */
    public static function infinitiesDataProvider(): array
    {
        return [
            'INF' => [INF],
            '-INF' => [-INF],
        ];
    }

    /**
     * Run the write and describe what it has left in the database.
     *
     * @param \Closure $write
     * @param string $email
     *
     * @return string
     */
    private function outcome(Closure $write, string $email): string
    {
        try {
            $write();
        } catch (QueryException) {
            return 'rejected';
        }

        return var_export(
            DB::table(User::table())->where('email', $email)->value('balance'),
            true,
        );
    }
}
