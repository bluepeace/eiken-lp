"""Generate AiKen affiliate banners using mascot illustrations."""
from __future__ import annotations

from pathlib import Path

from PIL import Image, ImageDraw, ImageFont, ImageFilter

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "assets" / "images" / "affiliate"
ASSETS = Path(
    r"C:\Users\s_moriyama\.cursor\projects\c-Users-s-moriyama-Documents-Projects-eiken-app\assets"
)

BRAND = (80, 194, 203)  # #50c2cb
WHITE = (255, 255, 255)
TEXT = (35, 35, 35)
SUB = (55, 55, 55)

FONT_B = r"C:\Windows\Fonts\YuGothB.ttc"
FONT_M = r"C:\Windows\Fonts\YuGothM.ttc"

# Prefer face-centered crops for small banners
SOURCES = {
    "300x250": ASSETS
    / "c__Users_s_moriyama_AppData_Roaming_Cursor_User_workspaceStorage_819d25f69009f84bf77facba3c1856a8_images_listening-3d808ec3-f08e-40e6-911a-130f5f32f557.jpg",
    "200x200": ASSETS
    / "c__Users_s_moriyama_AppData_Roaming_Cursor_User_workspaceStorage_819d25f69009f84bf77facba3c1856a8_images_check-6d016513-5a71-42be-a170-4c8a747ec803.jpg",
}


def load_font(path: str, size: int) -> ImageFont.FreeTypeFont:
    try:
        return ImageFont.truetype(path, size=size, index=0)
    except TypeError:
        return ImageFont.truetype(path, size=size)


def cover_crop(src: Image.Image, tw: int, th: int, focus=(0.5, 0.38)) -> Image.Image:
    """Scale to cover, then crop around focus point (x,y ratios)."""
    src = src.convert("RGB")
    sw, sh = src.size
    scale = max(tw / sw, th / sh)
    nw, nh = int(sw * scale + 0.5), int(sh * scale + 0.5)
    resized = src.resize((nw, nh), Image.Resampling.LANCZOS)
    cx, cy = int(nw * focus[0]), int(nh * focus[1])
    left = max(0, min(cx - tw // 2, nw - tw))
    top = max(0, min(cy - th // 2, nh - th))
    return resized.crop((left, top, left + tw, top + th))


def make_banner(
    size: tuple[int, int],
    src_path: Path,
    out_name: str,
    focus: tuple[float, float],
) -> Path:
    w, h = size
    bg = cover_crop(Image.open(src_path), w, h, focus=focus)

    # Soften bottom for text readability
    overlay = Image.new("RGBA", (w, h), (0, 0, 0, 0))
    od = ImageDraw.Draw(overlay)
    panel_top = int(h * 0.48)
    for i in range(h - panel_top):
        # gradient white panel
        t = i / max(1, h - panel_top - 1)
        alpha = int(150 + 90 * t)
        od.line([(0, panel_top + i), (w, panel_top + i)], fill=(255, 255, 255, alpha))
    # slight top brand strip
    od.rectangle([0, 0, w, max(5, h // 30)], fill=(*BRAND, 230))

    composed = Image.alpha_composite(bg.convert("RGBA"), overlay)
    draw = ImageDraw.Draw(composed)

    title = "英検対策アプリ「AiKen」"
    sub = "英検5級～1級、これ１つで。"
    cta = "今すぐ試してみる！ ＞"

    if w == 300:
        title_f = load_font(FONT_B, 17)
        sub_f = load_font(FONT_M, 13)
        cta_f = load_font(FONT_B, 13)
        title_y = int(h * 0.54)
        sub_y = title_y + 26
        cta_box = [22, h - 48, w - 22, h - 14]
        radius = 16
    else:
        title_f = load_font(FONT_B, 12)
        sub_f = load_font(FONT_M, 10)
        cta_f = load_font(FONT_B, 10)
        title_y = int(h * 0.54)
        sub_y = title_y + 20
        cta_box = [12, h - 38, w - 12, h - 10]
        radius = 12

    def center_text(text: str, fnt: ImageFont.ImageFont, y: int, fill) -> None:
        bbox = draw.textbbox((0, 0), text, font=fnt)
        tw = bbox[2] - bbox[0]
        # soft shadow for readability
        draw.text(((w - tw) // 2 + 1, y + 1), text, font=fnt, fill=(255, 255, 255, 180))
        draw.text(((w - tw) // 2, y), text, font=fnt, fill=fill)

    center_text(title, title_f, title_y, TEXT)
    center_text(sub, sub_f, sub_y, SUB)

    draw.rounded_rectangle(cta_box, radius=radius, fill=(*BRAND, 255))
    bbox = draw.textbbox((0, 0), cta, font=cta_f)
    tw = bbox[2] - bbox[0]
    th = bbox[3] - bbox[1]
    cx = (w - tw) // 2
    cy = cta_box[1] + ((cta_box[3] - cta_box[1]) - th) // 2 - 1
    draw.text((cx, cy), cta, font=cta_f, fill=WHITE)

    draw.rectangle([0, 0, w - 1, h - 1], outline=(210, 225, 228, 255))

    OUT.mkdir(parents=True, exist_ok=True)
    out = OUT / out_name
    composed.convert("RGB").save(out, "PNG", optimize=True)
    print(f"wrote {out} {composed.size}")
    return out


def main() -> None:
    make_banner(
        (300, 250),
        SOURCES["300x250"],
        "aiken-affiliate-300x250.png",
        focus=(0.48, 0.36),
    )
    make_banner(
        (200, 200),
        SOURCES["200x200"],
        "aiken-affiliate-200x200.png",
        focus=(0.52, 0.34),
    )


if __name__ == "__main__":
    main()
