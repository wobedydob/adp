# Benchmarks

Deze directory bevat alle performance benchmarks voor de geïmplementeerde algoritmes en datastructuren.

## Benchmarks uitvoeren

Alle benchmarks:

```bash
composer benchmark
```

Of:

```bash
php benchmarks/run-all.php
```

## Individuele benchmark uitvoeren

```bash
php benchmarks/Lists/ArrayListBenchmark.php
```

## Benchmark methodologie

- Elke benchmark wordt meerdere keren uitgevoerd (standaard 10x)
- Resultaten tonen min, max en gemiddelde execution time
- Verschillende dataset groottes worden getest (1e3, 1e4, 1e5)
- Verschillende data karakteristieken worden getest:
  - Random data
  - Bijna gesorteerde data
  - Omgekeerd gesorteerde data
- Reproduceerbare resultaten door vaste random seeds
