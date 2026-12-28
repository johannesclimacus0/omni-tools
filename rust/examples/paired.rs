use app::archive::{Entry, build};
use std::{
    io::{self, Write},
    path::PathBuf,
    time::Instant,
};
fn main() -> io::Result<()> {
    let dir = PathBuf::from(std::env::args_os().nth(1).expect("input directory"));
    let mut entries = vec![];
    for item in dir.read_dir()? {
        let item = item?;
        entries.push(Entry {
            source: item.path(),
            name: item.file_name().into_string().unwrap(),
        });
    }
    entries.sort_by(|a, b| a.name.cmp(&b.name));
    for command in io::stdin().lines() {
        let cmd = command?;
        let start = Instant::now();
        let archive = build(&entries)?;
        let size = archive.as_file().metadata()?.len();
        let ms = start.elapsed().as_secs_f64() * 1000.;
        if cmd == "verify" {
            std::fs::copy(archive.path(), dir.with_extension("rust.zip"))?;
        }
        drop(archive);
        println!("{ms:.6},{size}");
        io::stdout().flush()?;
    }
    Ok(())
}
