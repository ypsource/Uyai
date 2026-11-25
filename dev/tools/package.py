"""Package theme/uyai into dist/uyai-<version>.zip with forward-slash paths. Dev-only."""
import pathlib
import re
import zipfile

root = pathlib.Path(__file__).resolve().parents[2]
theme = root / "theme" / "uyai"
ver = re.search(r"^Version:\s*(\S+)", (theme / "style.css").read_text(encoding="utf8"), re.M).group(1)
out = root / "dist"
out.mkdir(exist_ok=True)
zpath = out / f"uyai-{ver}.zip"
skip = {".DS_Store", "Thumbs.db"}
with zipfile.ZipFile(zpath, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as z:
    for f in sorted(theme.rglob("*")):
        if f.is_file() and f.name not in skip and not f.name.endswith((".map", ".log", ".zip")):
            z.write(f, "uyai/" + f.relative_to(theme).as_posix())
print(zpath, zpath.stat().st_size)
