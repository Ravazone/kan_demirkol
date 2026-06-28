"""Referans mockup görselinden site asset'lerini kırpar."""
from PIL import Image
from pathlib import Path

SRC = Path(r"C:\Users\USER\.cursor\projects\c-xampp-htdocs-kan-demirkol\assets\c__Users_USER_AppData_Roaming_Cursor_User_workspaceStorage_9257fd79d757ef035d275d81ab7c06bc_images_WhatsApp_Image_2026-06-15_at_23.03.19-9c74929e-2fae-4abc-b4eb-32d50815c62a.png")
OUT = Path(r"c:\xampp\htdocs\kan_demirkol\assets\images")

img = Image.open(SRC)
w, h = img.size

crops = {
    "typewriter-logo.png": (0.02, 0.02, 0.09, 0.09),
    "typewriter-hero.jpg": (0.50, 0.10, 0.98, 0.52),
    "desk-lamp.jpg": (0.03, 0.68, 0.22, 0.88),
    "book-cover.jpg": (0.34, 0.56, 0.46, 0.82),
    "man-rain.jpg": (0.72, 0.56, 0.95, 0.86),
    "typewriter-key.png": (0.46, 0.88, 0.54, 0.98),
    "parchment-texture.jpg": (0.05, 0.12, 0.45, 0.48),
}

OUT.mkdir(parents=True, exist_ok=True)

for name, (x1, y1, x2, y2) in crops.items():
    box = (int(x1 * w), int(y1 * h), int(x2 * w), int(y2 * h))
    crop = img.crop(box)
    path = OUT / name
    if name.endswith(".jpg"):
        crop = crop.convert("RGB")
        crop.save(path, "JPEG", quality=92)
    else:
        crop.save(path, "PNG")
    print(f"{name}: {box} -> {crop.size}")
