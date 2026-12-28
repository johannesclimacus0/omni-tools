# ZIP build time

| Case | Input       |      PHP |     Rust | Speedup |
| ---- | ----------- | -------: | -------: | ------: |
| Low  | 5 × 100 KiB | 47.32 ms | 10.63 ms |   4.45× |
| Mid  | 20 × 1 MiB  |   1.63 s |   0.44 s |   3.73× |
| High | 100 × 2 MiB |  17.77 s |   4.52 s |   3.93× |

WSL2, median of six runs after warmup. Both builders use the same local files, alternating text and random bytes. Downloads excluded.

Run from the project root:

```sh
cargo build --release --example paired --manifest-path rust/Cargo.toml
python3 benchmark/paired.py
```
