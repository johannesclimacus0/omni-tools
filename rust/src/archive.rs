use std::{
    collections::HashSet,
    fs::File,
    io::{self, Write},
    path::PathBuf,
};
use tempfile::NamedTempFile;
use zip::{CompressionMethod, ZipWriter, write::SimpleFileOptions};

pub struct Entry {
    pub source: PathBuf,
    pub name: String,
}

fn validate(name: &str) -> io::Result<()> {
    for part in name.split('/') {
        let stem = part
            .split('.')
            .next()
            .unwrap_or_default()
            .trim_end_matches(' ')
            .to_uppercase();
        let reserved = matches!(stem.as_str(), "CON" | "PRN" | "AUX" | "NUL")
            || ["COM", "LPT"].iter().any(|prefix| {
                stem.strip_prefix(prefix)
                    .is_some_and(|s| !s.is_empty() && s.chars().count() == 1 && "123456789¹²³".contains(s))
            });
        if part.is_empty()
            || part.ends_with([' ', '.'])
            || reserved
            || part.chars().any(|c| c.is_ascii_control() || "<>:\"\\|?*".contains(c))
        {
            return Err(io::Error::other("invalid archive path"));
        }
    }
    Ok(())
}

pub fn build(entries: &[Entry]) -> io::Result<NamedTempFile> {
    if entries.is_empty() {
        return Err(io::Error::other("empty archive"));
    }
    let mut files = HashSet::new();
    let mut dirs = HashSet::new();
    let mut output = NamedTempFile::new()?;
    let mut zip = ZipWriter::new(output.as_file_mut());
    let options = SimpleFileOptions::default()
        .compression_method(CompressionMethod::Deflated)
        .compression_level(Some(6));
    for entry in entries {
        validate(&entry.name)?;
        let key = entry.name.to_lowercase();
        for (i, _) in key.match_indices('/') {
            if files.contains(&key[..i]) {
                return Err(io::Error::other("directory conflicts with file"));
            }
            dirs.insert(key[..i].to_owned());
        }
        if dirs.contains(&key) || !files.insert(key) {
            return Err(io::Error::other("duplicate path"));
        }
        if !entry.source.symlink_metadata()?.is_file() {
            return Err(io::Error::other("expected regular file"));
        }
        let mut input = File::open(&entry.source)?;
        zip.start_file(&entry.name, options)?;
        io::copy(&mut input, &mut zip)?;
    }
    zip.finish()?.flush()?;
    Ok(output)
}
