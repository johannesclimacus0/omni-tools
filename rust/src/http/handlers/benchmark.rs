use laravel::http::Json;
use serde_json::{Value, json};

pub async fn archive_small() -> Json<Value> {
    let files: usize = 5;
    let size_kib: usize = 100;
    let total_kib = files * size_kib;
    Json(json!({
        "files": files,
        "size_kib": size_kib,
        "total_kib": total_kib,
        "file_bytes": size_kib * 1024,
    }))
}

pub async fn download_small() -> laravel::http::Response {
    use laravel::http::Response;

    let result = tokio::task::spawn_blocking(|| {
        let dir = tempfile::tempdir()?;
        let mut entries = Vec::new();
        for i in 1..=5 {
            let name = format!("answer-{i:03}.txt");
            let source = dir.path().join(&name);
            std::fs::write(&source, [b'A'; 100 * 1024])?;
            entries.push(crate::archive::Entry { source, name });
        }
        let archive = crate::archive::build(&entries)?;
        std::fs::read(archive.path())
    })
    .await;

    match result {
        Ok(Ok(bytes)) => Response::new(bytes)
            .with_header("content-type", "application/zip")
            .with_header("content-disposition", "attachment; filename=homework-small.zip"),
        error => {
            tracing::error!(?error, "archive failed");
            Response::new("archive failed").with_status(500)
        }
    }
}
