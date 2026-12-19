<?php

namespace Tests\Unit\Grammars;

use Illuminate\Support\Facades\DB;
use Lapaliv\BulkUpsert\Contracts\BulkException;
use Lapaliv\BulkUpsert\Converters\MixedValueToSqlConverter;
use Lapaliv\BulkUpsert\Exceptions\BulkValueTypeIsNotSupported;
use Tests\App\Models\User;
use Tests\TestCaseWrapper;

/**
 * A query expression (`DB::raw()`) is never written into a statement as a value.
 *
 * Regression test. The converter of the values took the SQL out of an expression and then
 * bound that SQL as a plain string: `DB::raw('now()')` would have been stored as the text
 * `now()`, although its docblock promised that an expression gives its own SQL. Nothing of the
 * public API passes an expression to it, so the branch was dead and wrong; now an expression
 * is refused there like any other unsupported value, and the bulk refuses it before.
 *
 * @internal
 */
final class QueryExpressionValueTest extends TestCaseWrapper
{
    /**
     * The converter refuses an expression instead of binding its SQL as a string.
     *
     * @return void
     */
    public function testConverterRefusesExpression(): void
    {
        // arrange
        /** @var \Lapaliv\BulkUpsert\Converters\MixedValueToSqlConverter $sut */
        $sut = $this->getFromContainer(MixedValueToSqlConverter::class);
        $bindings = [];

        // assert
        $this->expectException(BulkValueTypeIsNotSupported::class);

        // act
        $sut->handle(DB::raw('now()'), $bindings);
    }

    /**
     * The bulk refuses an expression in the attributes and writes nothing.
     *
     * @return void
     */
    public function testBulkRefusesExpressionAttribute(): void
    {
        // arrange
        $user = User::factory()->make();
        $user->setRawAttributes(['name' => DB::raw("'raw'")] + $user->getAttributes());

        // act
        try {
            User::query()->bulk()->create([$user]);
            self::fail('The expression has been accepted.');
        } catch (BulkException) {
            //
        }

        // assert
        $this->assertDatabaseMissing(User::table(), ['email' => $user->email]);
    }
}
