<?php

namespace Tests\Unit;

use App\Http\Controllers\ScannerController;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Property-based tests for ScannerController::parseStudentId
 *
 * Validates: Requirements 8.2, 8.3, 8.4, 8.5, 8.6, 8.8
 *
 * Property 1 (Req 8.8): Round-trip consistency
 *   - Parsing a plain ID string returns the same string.
 *   - Parsing a JSON-encoded ID returns the same ID regardless of which key is used.
 */
class ScannerControllerParseStudentIdTest extends TestCase
{
    private ReflectionMethod $method;
    private ScannerController $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new ScannerController();
        $this->method = new ReflectionMethod(ScannerController::class, 'parseStudentId');
        $this->method->setAccessible(true);
    }

    private function parse(string $raw): ?string
    {
        return $this->method->invoke($this->controller, $raw);
    }

    // -------------------------------------------------------------------------
    // Helpers: random ID generators
    // -------------------------------------------------------------------------

    /**
     * Generate a random plain student ID using alphanumeric chars, hyphens, underscores.
     * Optionally prefixed with CSU-.
     */
    private function randomPlainId(bool $csuPrefix = false): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
        $len = random_int(3, 16);
        $suffix = '';
        for ($i = 0; $i < $len; $i++) {
            $suffix .= $chars[random_int(0, strlen($chars) - 1)];
        }
        // Ensure no leading/trailing hyphens or underscores that could be trimmed oddly
        $suffix = trim($suffix, '-_');
        if ($suffix === '') $suffix = 'ID' . random_int(1, 999);
        return $csuPrefix ? 'CSU-' . $suffix : $suffix;
    }

    // -------------------------------------------------------------------------
    // Req 8.2 & 8.3: Plain string acceptance
    // -------------------------------------------------------------------------

    /**
     * Req 8.3: Plain alphanumeric/hyphen/underscore strings are returned as-is.
     */
    public function test_plain_alphanumeric_string_returns_itself(): void
    {
        $cases = ['ABC123', 'student001', 'ID_42', 'foo-bar', 'a', 'Z9'];
        foreach ($cases as $id) {
            $this->assertSame($id, $this->parse($id), "Plain ID '$id' should parse to itself");
        }
    }

    /**
     * Req 8.2: Strings beginning with CSU- are returned as-is.
     */
    public function test_csu_prefixed_string_returns_itself(): void
    {
        $cases = ['CSU-0001', 'CSU-ABCD', 'CSU-123', 'CSU-abc_def'];
        foreach ($cases as $id) {
            $this->assertSame($id, $this->parse($id), "CSU-prefixed ID '$id' should parse to itself");
        }
    }

    /**
     * Req 8.3: Strings with whitespace are trimmed before matching.
     */
    public function test_plain_string_with_surrounding_whitespace_is_trimmed(): void
    {
        $this->assertSame('CSU-0001', $this->parse('  CSU-0001  '));
        $this->assertSame('student42', $this->parse("\tstudent42\n"));
    }

    // -------------------------------------------------------------------------
    // Req 8.4: JSON with student_id key
    // -------------------------------------------------------------------------

    /**
     * Req 8.4: JSON with student_id key returns the student_id value.
     */
    public function test_json_with_student_id_key_returns_student_id(): void
    {
        $cases = [
            ['student_id' => 'CSU-0001'],
            ['student_id' => 'ABC123', 'id' => 'OTHER', 'studentId' => 'ALSO_OTHER'],
            ['student_id' => 'foo_bar-42', 'extra' => 'ignored'],
        ];
        foreach ($cases as $payload) {
            $raw = json_encode($payload);
            $this->assertSame($payload['student_id'], $this->parse($raw),
                "JSON payload should return student_id value");
        }
    }

    // -------------------------------------------------------------------------
    // Req 8.5: JSON with id key (no student_id)
    // -------------------------------------------------------------------------

    /**
     * Req 8.5: JSON without student_id but with id key returns the id value.
     */
    public function test_json_with_id_key_no_student_id_returns_id(): void
    {
        $cases = [
            ['id' => 'CSU-0002'],
            ['id' => 'student99', 'studentId' => 'IGNORED'],
            ['id' => 'XYZ-001', 'name' => 'ignored'],
        ];
        foreach ($cases as $payload) {
            $raw = json_encode($payload);
            $this->assertSame($payload['id'], $this->parse($raw),
                "JSON payload without student_id should return id value");
        }
    }

    // -------------------------------------------------------------------------
    // Req 8.6: JSON with studentId key (no student_id or id)
    // -------------------------------------------------------------------------

    /**
     * Req 8.6: JSON without student_id or id but with studentId key returns studentId value.
     */
    public function test_json_with_studentId_key_only_returns_studentId(): void
    {
        $cases = [
            ['studentId' => 'CSU-0003'],
            ['studentId' => 'student77', 'other' => 'ignored'],
        ];
        foreach ($cases as $payload) {
            $raw = json_encode($payload);
            $this->assertSame($payload['studentId'], $this->parse($raw),
                "JSON payload with only studentId should return studentId value");
        }
    }

    // -------------------------------------------------------------------------
    // Req 8.7: JSON with none of the expected keys returns null
    // -------------------------------------------------------------------------

    /**
     * Req 8.7: JSON with none of the expected keys returns null.
     */
    public function test_json_with_no_recognized_key_returns_null(): void
    {
        $cases = [
            ['name' => 'Juan', 'code' => '123'],
            ['foo' => 'bar'],
            [],
        ];
        foreach ($cases as $payload) {
            $raw = json_encode($payload);
            $this->assertNull($this->parse($raw),
                "JSON with no recognized key should return null");
        }
    }

    // -------------------------------------------------------------------------
    // Property 1 (Req 8.8): Round-trip consistency — plain IDs
    // -------------------------------------------------------------------------

    /**
     * **Validates: Requirements 8.8**
     *
     * Property 1a: For any valid plain ID string, parseStudentId(id) === id.
     * Generates 60 random plain IDs (with and without CSU- prefix) and asserts round-trip.
     */
    public function test_property_plain_id_round_trip_consistency(): void
    {
        $generated = 0;

        // 30 random plain IDs without CSU- prefix
        for ($i = 0; $i < 30; $i++) {
            $id = $this->randomPlainId(false);
            $result = $this->parse($id);
            $this->assertSame($id, $result,
                "Round-trip failed for plain ID '$id': got " . var_export($result, true));
            $generated++;
        }

        // 30 random CSU-prefixed IDs
        for ($i = 0; $i < 30; $i++) {
            $id = $this->randomPlainId(true);
            $result = $this->parse($id);
            $this->assertSame($id, $result,
                "Round-trip failed for CSU-prefixed ID '$id': got " . var_export($result, true));
            $generated++;
        }

        $this->assertSame(60, $generated, 'Should have tested 60 generated IDs');
    }

    // -------------------------------------------------------------------------
    // Property 1 (Req 8.8): Round-trip consistency — JSON-encoded IDs
    // -------------------------------------------------------------------------

    /**
     * **Validates: Requirements 8.8**
     *
     * Property 1b: For any valid plain ID encoded as JSON with student_id key,
     * parseStudentId(json_encode(['student_id' => id])) === id.
     * Generates 50 random IDs and asserts round-trip for each JSON key variant.
     */
    public function test_property_json_student_id_key_round_trip(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $id = $this->randomPlainId(random_int(0, 1) === 1);
            $raw = json_encode(['student_id' => $id]);
            $result = $this->parse($raw);
            $this->assertSame($id, $result,
                "Round-trip failed for JSON student_id key with ID '$id'");
        }
    }

    /**
     * **Validates: Requirements 8.8**
     *
     * Property 1c: For any valid plain ID encoded as JSON with id key (no student_id),
     * parseStudentId(json_encode(['id' => id])) === id.
     */
    public function test_property_json_id_key_round_trip(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $id = $this->randomPlainId(random_int(0, 1) === 1);
            $raw = json_encode(['id' => $id]);
            $result = $this->parse($raw);
            $this->assertSame($id, $result,
                "Round-trip failed for JSON id key with ID '$id'");
        }
    }

    /**
     * **Validates: Requirements 8.8**
     *
     * Property 1d: For any valid plain ID encoded as JSON with studentId key (no student_id or id),
     * parseStudentId(json_encode(['studentId' => id])) === id.
     */
    public function test_property_json_studentId_key_round_trip(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $id = $this->randomPlainId(random_int(0, 1) === 1);
            $raw = json_encode(['studentId' => $id]);
            $result = $this->parse($raw);
            $this->assertSame($id, $result,
                "Round-trip failed for JSON studentId key with ID '$id'");
        }
    }

    /**
     * **Validates: Requirements 8.8**
     *
     * Property 1e: Priority order is respected — student_id wins over id and studentId,
     * id wins over studentId. Verified across 50 random payloads with all three keys present.
     */
    public function test_property_json_key_priority_order(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $studentId = $this->randomPlainId();
            $id        = $this->randomPlainId();
            $studentIdKey = $this->randomPlainId();

            // All three keys present: student_id wins
            $raw = json_encode([
                'student_id' => $studentId,
                'id'         => $id,
                'studentId'  => $studentIdKey,
            ]);
            $this->assertSame($studentId, $this->parse($raw),
                "student_id should take priority over id and studentId");

            // id and studentId present (no student_id): id wins
            $raw2 = json_encode([
                'id'        => $id,
                'studentId' => $studentIdKey,
            ]);
            $this->assertSame($id, $this->parse($raw2),
                "id should take priority over studentId when student_id is absent");
        }
    }

    // -------------------------------------------------------------------------
    // Edge cases
    // -------------------------------------------------------------------------

    /**
     * Non-JSON, non-plain strings (e.g. with spaces or special chars) return null.
     */
    public function test_invalid_strings_return_null(): void
    {
        $cases = [
            'hello world',   // space — not plain, not JSON
            'foo@bar',       // @ not allowed in plain
            '{bad json}',    // invalid JSON
            '',              // empty string
        ];
        foreach ($cases as $raw) {
            $this->assertNull($this->parse($raw),
                "Expected null for invalid input: " . var_export($raw, true));
        }
    }
}
