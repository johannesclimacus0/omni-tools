from statistics import median
import subprocess
import tempfile
import zipfile
from contextlib import ExitStack
from pathlib import Path

binary = 'rust/target/release/examples/paired'


def request(worker, command):
    worker.stdin.write(command + '\n')
    worker.stdin.flush()
    ms, size = worker.stdout.readline().strip().split(',')
    return float(ms), int(size)


def check(directory, runtime):
    with zipfile.ZipFile(directory.with_suffix('.' + runtime + '.zip')) as archive:
        if archive.namelist() != sorted(p.name for p in directory.iterdir()):
            raise ValueError(f'{runtime}: unexpected archive entries')
        for name in archive.namelist():
            if archive.read(name) != (directory / name).read_bytes():
                raise ValueError(f'{runtime}: invalid file {name}')


def case(label, files, kib):
    with tempfile.TemporaryDirectory() as tmp, ExitStack() as stack:
        directory = Path(tmp) / 'input'
        directory.mkdir()

        def start(args):
            return stack.enter_context(subprocess.Popen(
                args, stdin=subprocess.PIPE, stdout=subprocess.PIPE, text=True))

        php = start(['php', 'benchmark/paired.php', str(directory), str(files), str(kib)])
        if php.stdout.readline().strip() != 'ready':
            raise RuntimeError('PHP generator failed')
        rust = start([binary, str(directory)])
        for runtime, worker in [('php', php), ('rust', rust)]:
            request(worker, 'verify')
            check(directory, runtime)
        times = {php: [], rust: []}
        for run in range(1, 7):
            order = [php, rust] if run % 2 else [rust, php]
            for worker in order:
                ms, _ = request(worker, 'run')
                times[worker].append(ms)
        php_ms, rust_ms = median(times[php]), median(times[rust])
        print(f'{label:<6} {php_ms:10.2f} {rust_ms:10.2f} {php_ms/rust_ms:7.2f}x', flush=True)


if __name__ == '__main__':
    print('Case       PHP ms    Rust ms  Speedup')
    case('Low', 5, 100)
    case('Mid', 20, 1024)
    case('High', 100, 2048)
