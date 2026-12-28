use crate::http::handlers::{benchmark, oxidize};
use laravel::prelude::*;

pub fn routes(route: &mut Router) {
    route.get("/oxidize/health", oxidize::health);
    route.get("/oxidize/whoami", oxidize::whoami);
    route.get("/benchmark/homework/archive/small", benchmark::archive_small);
    route.get("/benchmark/homework/archive/small.zip", benchmark::download_small);
}
