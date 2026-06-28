# attr

PHP library for checking the presence of attributes on classes, properties, methods, parameters, functions, class constants, and enum cases.

## Requirements

- PHP 8.0+

## Installation

```bash
composer require damirco/attr
```

## Usage

```php
use Damirco\Attr\ClassAttribute;
use Damirco\Attr\PropertyAttribute;
use Damirco\Attr\MethodAttribute;
use Damirco\Attr\ParameterAttribute;
use Damirco\Attr\FunctionAttribute;
use Damirco\Attr\ClassConstantAttribute;
use Damirco\Attr\EnumCaseAttribute;
```

### Check class attributes

```php
$attribute = new ClassAttribute(MyAttribute::class);

$attribute->isPresentOn(MyClass::class);       // by class name
$attribute->isPresentOn(new MyClass());         // by instance
```

### Check property attributes

```php
$attribute = new PropertyAttribute(MyAttribute::class);

$attribute->isPresentOn(MyClass::class, 'propertyName');
```

### Check method attributes

```php
$attribute = new MethodAttribute(MyAttribute::class);

$attribute->isPresentOn(MyClass::class, 'methodName');
```

### Check parameter attributes

```php
$attribute = new ParameterAttribute(MyAttribute::class);

$attribute->isPresentOn(myFunction(...), 'paramName');
```

### Check function attributes

```php
$attribute = new FunctionAttribute(MyAttribute::class);

$attribute->isPresentOn(myFunction(...));
```

### Check class constant attributes

```php
$attribute = new ClassConstantAttribute(MyAttribute::class);

$attribute->isPresentOn(MyClass::class, 'CONSTANT_NAME');
```

### Check enum case attributes

```php
$attribute = new EnumCaseAttribute(MyAttribute::class);

$attribute->isPresentOn(MyEnum::class, 'CASE_NAME');
```

## Available classes

| Class | Checks |
|---|---|
| `ClassAttribute` | Class-level attributes |
| `PropertyAttribute` | Property attributes |
| `MethodAttribute` | Method attributes |
| `ParameterAttribute` | Function/method parameter attributes |
| `FunctionAttribute` | Function attributes |
| `ClassConstantAttribute` | Class constant attributes |
| `EnumCaseAttribute` | Enum case attributes |

## Configuration

All classes extend `AbstractAttribute` and accept two constructor parameters:

```php
new ClassAttribute(
    attribute_class: MyAttribute::class,  // attribute to check for
    flags: \ReflectionAttribute::IS_INSTANCEOF  // matching mode (default)
);
```

### Flags

- `\ReflectionAttribute::IS_INSTANCEOF` (default) — matches if the attribute is an instance of the given class
- `0` — exact class match only

### Fluent setters

```php
$attribute = new ClassAttribute(MyAttribute::class)
    ->setAttributeClass(AnotherAttribute::class)
    ->setFlags(0);
```

## Testing

```bash
composer test
```

## License

[MIT](LICENSE)
