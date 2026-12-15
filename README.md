# ADP: algorithms and data structures

Algorithms and data structures written from scratch in C#, with tests and benchmarks.

> **Looking for the PHP version?** It moved to the branch
> [`php`](https://github.com/wobedydob/adp/tree/php), complete with its tests, benchmarks
> and history. `master` holds the C# version.

| Branch | Version | Status |
| --- | --- | --- |
| [`master`](https://github.com/wobedydob/adp/tree/master) | C# (.NET 10) | current, built up part by part |
| [`php`](https://github.com/wobedydob/adp/tree/php) | PHP 8 | earlier version, no longer changed |

## Requirements

[.NET 10 SDK](https://dotnet.microsoft.com/download/dotnet/10.0)

## Usage

Run the tests:

```bash
dotnet test
```

Run the benchmarks:

```bash
dotnet run --project benchmarks -c Release
```

## Structure

| Folder | Content |
| --- | --- |
| `src/` | the algorithms and data structures |
| `tests/` | unit tests (xUnit) |
| `benchmarks/` | measurements of the execution time |
