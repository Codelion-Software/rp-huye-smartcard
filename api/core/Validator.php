<?php
declare(strict_types=1);

/**
 * Shared input validator. Rules syntax:
 *  ['field' => 'required email max:150', 'regNo' => 'required regNo', ...]
 * Rule list: required, email, phone, regNo, date, int, min:n, max:n,
 *            in:a,b,c, password, fk:table,column
 */
final class Validator
{
    /** @return array<string,string> field → error message (empty = valid) */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleStr) {
            $value = $data[$field] ?? null;
            if (is_string($value)) $value = trim($value);
            foreach (explode(' ', (string)$ruleStr) as $rule) {
                $msg = self::apply($rule, $field, $value, $data);
                if ($msg !== null) { $errors[$field] = $msg; break; }
            }
        }
        return $errors;
    }

    public static function throwIfInvalid(array $data, array $rules): void
    {
        $e = self::validate($data, $rules);
        if ($e) {
            throw new HttpError('Validation failed.', 422, $e);
        }
    }

    private static function apply(string $rule, string $field, mixed $value, array $data): ?string
    {
        [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);

        $filled = $value !== null && $value !== '' && $value !== [];
        if ($name === 'required') {
            return $filled ? null : 'This field is required.';
        }
        if (!$filled) return null; // other rules only apply when present

        switch ($name) {
            case 'email':
                return filter_var((string)$value, FILTER_VALIDATE_EMAIL) ? null : 'Invalid email address.';
            case 'phone': // +250XXXXXXXXX
                return preg_match('/^\+250\d{9}$/', (string)$value) ? null : 'Phone must be +250XXXXXXXXX.';
            case 'regNo':
                return preg_match('/^\d{2}RP\d{5}$/', (string)$value) ? null : 'Registration number must look like 25RP10198.';
            case 'date':
                $d = \DateTime::createFromFormat('Y-m-d', (string)$value);
                return ($d && $d->format('Y-m-d') === $value) ? null : 'Date must be YYYY-MM-DD.';
            case 'datetime':
                return (\DateTime::createFromFormat('Y-m-d\TH:i:s', (string)$value) || strtotime((string)$value)) ? null : 'Invalid datetime.';
            case 'int':
                return filter_var($value, FILTER_VALIDATE_INT) ? null : 'Must be a whole number.';
            case 'numeric':
                return is_numeric($value) ? null : 'Must be a number.';
            case 'min':
                if (is_string($value)) return mb_strlen($value) >= (int)$arg ? null : "Minimum length is $arg.";
                return (float)$value >= (float)$arg ? null : "Minimum value is $arg.";
            case 'max':
                if (is_string($value)) return mb_strlen($value) <= (int)$arg ? null : "Maximum length is $arg.";
                return (float)$value <= (float)$arg ? null : "Maximum value is $arg.";
            case 'in':
                $opts = explode(',', (string)$arg);
                return in_array((string)$value, $opts, true) ? null : 'Invalid value. Allowed: ' . $arg . '.';
            case 'password':
                $ok = strlen((string)$value) >= 8
                    && preg_match('/[A-Z]/', (string)$value)
                    && preg_match('/[a-z]/', (string)$value)
                    && preg_match('/\d/', (string)$value)
                    && preg_match('/[^A-Za-z0-9]/', (string)$value);
                return $ok ? null : 'Password needs 8+ chars with upper, lower, digit and symbol.';
            case 'fk':
<<<<<<< HEAD
                /* Syntax: fk:tableName,columnName  e.g. fk:departments,id */
                $parts = explode(',', (string)$arg, 2);
                if (count($parts) !== 2) return null;
                [$table, $column] = $parts;
                $table  = preg_replace('/[^a-z0-9_]/i', '', $table);   // whitelist table names
                $column = preg_replace('/[^a-z0-9_]/i', '', $column);  // whitelist column names
                $exists = Db::val("SELECT COUNT(*) FROM `$table` WHERE `$column` = ?", [$value]);
=======
                [$table, $column] = array_pad(explode('.', (string)$arg), 2, []);
                $exists = Db::val("SELECT COUNT(*) FROM `$table` WHERE `$column` = ?", [(int)$value]);
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
                return $exists ? null : 'Referenced record does not exist.';
            case 'emailUnique':
                $exists = Db::val("SELECT COUNT(*) FROM students WHERE email = ?" . (isset($data['id']) ? ' AND id != ?' : ''), isset($data['id']) ? [(string)$value, (int)$data['id']] : [(string)$value]);
                return $exists ? null : 'This email is already in use.';
            default:
                return null;
        }
    }
}
