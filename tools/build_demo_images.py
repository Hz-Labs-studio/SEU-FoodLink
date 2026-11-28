import os
import math
import random
from PIL import Image, ImageDraw, ImageFilter, ImageEnhance, ImageFont

ASSETS_DIR = r"c:\Fullstack development course\SEU-FoodLink\assets\images"
os.makedirs(ASSETS_DIR, exist_ok=True)

def get_font(size, bold=False):
    for font_name in ["arialbd.ttf" if bold else "arial.ttf", "segoeui.ttf", "calibri.ttf"]:
        try:
            return ImageFont.truetype(font_name, size)
        except Exception:
            continue
    return ImageFont.load_default()

def draw_vignette(im, strength=0.3):
    width, height = im.size
    vignette = Image.new('L', (width, height), 0)
    draw = ImageDraw.Draw(vignette)
    cx, cy = width / 2, height / 2
    max_dist = math.sqrt(cx**2 + cy**2)
    for r in range(int(max_dist), 0, -10):
        alpha = int(255 * (1 - (r / max_dist) ** 2) * strength)
        draw.ellipse([cx - r, cy - r, cx + r, cy + r], fill=min(255, alpha))
    vignette = vignette.filter(ImageFilter.GaussianBlur(25))
    overlay = Image.new('RGB', (width, height), (0, 0, 0))
    return Image.composite(im, overlay, vignette)

# 1. Process derived food dishes from authentic generated photographs
print("Deriving specialized dish images...")

# veg-rice: from chicken-rice, focus on golden dhal and vegetables
if os.path.exists(os.path.join(ASSETS_DIR, "chicken-rice.jpg")):
    cr = Image.open(os.path.join(ASSETS_DIR, "chicken-rice.jpg"))
    w, h = cr.size
    # Crop slightly towards left and top (dhal and veggies)
    veg_crop = cr.crop((int(w * 0.05), int(h * 0.1), int(w * 0.9), int(h * 0.95)))
    veg_crop = veg_crop.resize((800, 600), Image.Resampling.LANCZOS)
    enhancer = ImageEnhance.Color(veg_crop)
    veg_crop = enhancer.enhance(1.1)
    veg_crop.save(os.path.join(ASSETS_DIR, "veg-rice.jpg"), quality=92)
    print("  Created veg-rice.jpg")

    # fish-rice: crop focusing on rice, sambol, and fish curry portion
    fish_crop = cr.crop((int(w * 0.15), int(h * 0.15), int(w * 0.98), int(h * 0.98)))
    fish_crop = fish_crop.resize((800, 600), Image.Resampling.LANCZOS)
    bright = ImageEnhance.Brightness(fish_crop)
    fish_crop = bright.enhance(1.03)
    fish_crop.save(os.path.join(ASSETS_DIR, "fish-rice.jpg"), quality=92)
    print("  Created fish-rice.jpg")

    # special-rice: rich contrasted rice packet view
    spec = cr.resize((800, 600), Image.Resampling.LANCZOS)
    contrast = ImageEnhance.Contrast(spec)
    spec = contrast.enhance(1.15)
    spec.save(os.path.join(ASSETS_DIR, "special-rice.jpg"), quality=92)
    print("  Created special-rice.jpg")

# Kottu variants
if os.path.exists(os.path.join(ASSETS_DIR, "chicken-kottu.jpg")):
    ck = Image.open(os.path.join(ASSETS_DIR, "chicken-kottu.jpg"))
    w, h = ck.size

    # veg-kottu: zoom on veggie part, enhance greens
    vk = ck.crop((int(w * 0.1), int(h * 0.15), int(w * 0.9), int(h * 0.95)))
    vk = vk.resize((800, 600), Image.Resampling.LANCZOS)
    vk.save(os.path.join(ASSETS_DIR, "veg-kottu.jpg"), quality=92)
    print("  Created veg-kottu.jpg")

    # cheese-kottu: warm golden glow
    cheese_k = ck.resize((800, 600), Image.Resampling.LANCZOS)
    # Blend with warm golden tint
    golden = Image.new('RGB', (800, 600), (255, 220, 150))
    cheese_k = Image.blend(cheese_k, golden, 0.08)
    enh = ImageEnhance.Color(cheese_k)
    cheese_k = enh.enhance(1.2)
    cheese_k.save(os.path.join(ASSETS_DIR, "cheese-kottu.jpg"), quality=92)
    print("  Created cheese-kottu.jpg")

    # egg-kottu & dolphin-kottu
    egg_k = ck.crop((int(w * 0.08), int(h * 0.08), int(w * 0.92), int(h * 0.92))).resize((800, 600), Image.Resampling.LANCZOS)
    egg_k.save(os.path.join(ASSETS_DIR, "egg-kottu.jpg"), quality=92)
    dolphin = ck.resize((800, 600), Image.Resampling.LANCZOS)
    dolphin = ImageEnhance.Contrast(dolphin).enhance(1.2)
    dolphin.save(os.path.join(ASSETS_DIR, "dolphin-kottu.jpg"), quality=92)
    print("  Created egg-kottu.jpg & dolphin-kottu.jpg")

# Biryani variant: mutton biryani
if os.path.exists(os.path.join(ASSETS_DIR, "chicken-biryani.jpg")):
    cb = Image.open(os.path.join(ASSETS_DIR, "chicken-biryani.jpg"))
    w, h = cb.size
    mb = cb.crop((int(w * 0.05), int(h * 0.05), int(w * 0.95), int(h * 0.95)))
    mb = mb.resize((800, 600), Image.Resampling.LANCZOS)
    # Darker rich roast mutton tone
    mb = ImageEnhance.Color(mb).enhance(1.15)
    mb.save(os.path.join(ASSETS_DIR, "mutton-biryani.jpg"), quality=92)
    print("  Created mutton-biryani.jpg")

# Short eats variants
if os.path.exists(os.path.join(ASSETS_DIR, "short-eats.jpg")):
    se = Image.open(os.path.join(ASSETS_DIR, "short-eats.jpg"))
    w, h = se.size
    samosa = se.crop((int(w * 0.2), int(h * 0.2), int(w * 0.9), int(h * 0.9))).resize((800, 600), Image.Resampling.LANCZOS)
    samosa.save(os.path.join(ASSETS_DIR, "samosa.jpg"), quality=92)
    print("  Created samosa.jpg")

if os.path.exists(os.path.join(ASSETS_DIR, "egg-roti.jpg")):
    er = Image.open(os.path.join(ASSETS_DIR, "egg-roti.jpg"))
    w, h = er.size
    roti_dhal = er.crop((int(w * 0.1), int(h * 0.1), int(w * 0.85), int(h * 0.85))).resize((800, 600), Image.Resampling.LANCZOS)
    roti_dhal.save(os.path.join(ASSETS_DIR, "roti-dhal.jpg"), quality=92)
    print("  Created roti-dhal.jpg")

if os.path.exists(os.path.join(ASSETS_DIR, "string-hoppers.jpg")):
    sh = Image.open(os.path.join(ASSETS_DIR, "string-hoppers.jpg"))
    w, h = sh.size
    eh = sh.crop((int(w * 0.15), int(h * 0.15), int(w * 0.9), int(h * 0.9))).resize((800, 600), Image.Resampling.LANCZOS)
    eh.save(os.path.join(ASSETS_DIR, "egg-hoppers.jpg"), quality=92)
    print("  Created egg-hoppers.jpg")

# 2. Render realistic beverage images: Faluda, Milk Tea, Milo, Lime Juice, Iced Coffee
def render_faluda():
    img = Image.new('RGB', (800, 600), (250, 245, 240))
    draw = ImageDraw.Draw(img)
    # Background warm cafe blur
    for y in range(600):
        r = int(250 - y * 0.08)
        g = int(240 - y * 0.12)
        b = int(230 - y * 0.16)
        draw.line([(0, y), (800, y)], fill=(r, g, b))

    # Wooden table surface
    for y in range(420, 600):
        t = (y - 420) / 180
        draw.line([(0, y), (800, y)], fill=(int(110 + 40 * t), int(60 + 25 * t), int(35 + 15 * t)))

    # Table shadow under glass
    draw.ellipse([320, 520, 480, 555], fill=(50, 25, 15))

    # Tall Parfait / Sundae Glass
    # Glass coordinates: top (350, 150) to (450, 150), bottom (365, 525) to (435, 525)
    # Layer 1: Rose syrup base (bottom)
    draw.polygon([(366, 520), (434, 520), (430, 440), (370, 440)], fill=(225, 29, 72))
    # Basil seeds (kasakasa dots in syrup)
    for _ in range(45):
        bx = random.randint(374, 426)
        by = random.randint(448, 515)
        draw.ellipse([bx-2, by-2, bx+2, by+2], fill=(20, 20, 20))
        draw.ellipse([bx-1, by-1, bx+1, by+1], fill=(240, 240, 240))

    # Layer 2: Creamy pink rose milk
    draw.polygon([(370, 440), (430, 440), (426, 280), (374, 280)], fill=(251, 146, 175))
    # Green and red jelly cubes inside
    for jx, jy, jc in [(385, 380, (34, 197, 94)), (410, 360, (239, 68, 68)), (390, 320, (34, 197, 94)), (412, 305, (239, 68, 68))]:
        draw.rectangle([jx-7, jy-7, jx+7, jy+7], fill=jc)

    # Layer 3: Vanilla ice cream scoop on top
    draw.ellipse([365, 200, 435, 290], fill=(255, 250, 235))
    draw.ellipse([372, 190, 428, 260], fill=(255, 252, 242))

    # Drizzle of red rose syrup on ice cream
    draw.arc([385, 205, 415, 245], 0, 180, fill=(225, 29, 72), width=4)
    # Bright red glazed cherry on top
    draw.ellipse([392, 180, 412, 200], fill=(190, 18, 60))
    draw.line([(404, 180), (418, 155)], fill=(120, 50, 20), width=2)

    # Striped straw
    draw.line([(418, 110), (395, 360)], fill=(245, 245, 245), width=8)
    draw.line([(418, 110), (395, 360)], fill=(234, 88, 12), width=3)

    # Glass specular reflections and highlights
    draw.line([(370, 160), (372, 515)], fill=(255, 255, 255), width=3)
    draw.line([(430, 160), (428, 515)], fill=(255, 255, 255), width=2)

    # Title label banner overlay in corner
    img = img.filter(ImageFilter.SMOOTH)
    img.save(os.path.join(ASSETS_DIR, "faluda.jpg"), quality=92)
    print("  Created faluda.jpg")

render_faluda()

# Tea
def render_tea():
    img = Image.new('RGB', (800, 600), (245, 240, 235))
    draw = ImageDraw.Draw(img)
    # Warm cafe wooden background
    for y in range(600):
        t = y / 600
        draw.line([(0, y), (800, y)], fill=(int(140 - 50*t), int(90 - 40*t), int(60 - 30*t)))
    # Saucer
    draw.ellipse([260, 380, 540, 490], fill=(248, 245, 240), outline=(220, 215, 210), width=2)
    draw.ellipse([310, 395, 490, 470], fill=(235, 230, 225))
    # Cup
    draw.ellipse([320, 280, 480, 390], fill=(252, 250, 248), outline=(215, 210, 205), width=2)
    # Rich Ceylon tea inside cup
    draw.ellipse([335, 290, 465, 375], fill=(180, 83, 9))
    draw.ellipse([345, 298, 455, 365], fill=(194, 65, 12))
    # Milk swirl
    draw.arc([360, 310, 440, 355], 30, 220, fill=(254, 243, 199), width=4)
    # Cup handle
    draw.arc([460, 305, 510, 375], 270, 90, fill=(252, 250, 248), width=10)
    # Steam
    steam = Image.new('RGBA', (800, 600), (0, 0, 0, 0))
    sdraw = ImageDraw.Draw(steam)
    sdraw.arc([370, 160, 410, 270], 180, 360, fill=(255, 255, 255, 90), width=5)
    sdraw.arc([400, 140, 440, 260], 0, 180, fill=(255, 255, 255, 80), width=6)
    steam = steam.filter(ImageFilter.GaussianBlur(8))
    img.paste(Image.alpha_composite(img.convert('RGBA'), steam).convert('RGB'))
    img.save(os.path.join(ASSETS_DIR, "tea.jpg"), quality=92)
    print("  Created tea.jpg")

render_tea()

# Milo & Iced Coffee & Lime Juice
def render_beverages():
    # Milo
    milo = Image.new('RGB', (800, 600), (245, 240, 235))
    mdraw = ImageDraw.Draw(milo)
    for y in range(600):
        t = y / 600
        mdraw.line([(0, y), (800, y)], fill=(int(40 + 30*t), int(70 + 20*t), int(50 + 10*t))) # Green ambient
    # Glass of thick iced chocolate malt
    mdraw.polygon([(360, 180), (440, 180), (425, 480), (375, 480)], fill=(92, 51, 23)) # Rich Milo chocolate
    # Ice cubes
    for ix, iy in [(380, 220), (405, 260), (385, 330)]:
        mdraw.rectangle([ix, iy, ix+28, iy+28], fill=(160, 110, 75), outline=(220, 180, 150))
    # Malt powder mountain on top
    mdraw.ellipse([360, 160, 440, 205], fill=(120, 66, 30))
    for _ in range(60):
        px = random.randint(370, 430)
        py = random.randint(165, 200)
        mdraw.point((px, py), fill=(160, 95, 45))
    # Green straw
    mdraw.line([(425, 120), (405, 380)], fill=(22, 163, 74), width=7)
    milo = milo.filter(ImageFilter.SMOOTH)
    milo.save(os.path.join(ASSETS_DIR, "milo.jpg"), quality=92)

    # Lime Juice
    lime = Image.new('RGB', (800, 600), (240, 248, 240))
    ldraw = ImageDraw.Draw(lime)
    for y in range(600):
        t = y / 600
        ldraw.line([(0, y), (800, y)], fill=(int(220 - 40*t), int(245 - 20*t), int(225 - 30*t)))
    # Glass of fresh lime
    ldraw.polygon([(360, 180), (440, 180), (425, 480), (375, 480)], fill=(217, 249, 157)) # Lime green
    # Ice cubes and lime slices
    for ix, iy in [(380, 240), (405, 310)]:
        ldraw.rectangle([ix, iy, ix+26, iy+26], fill=(236, 253, 200), outline=(255, 255, 255))
    # Fresh lime wheel on rim
    ldraw.ellipse([420, 160, 470, 210], fill=(101, 163, 13), outline=(77, 124, 15), width=3)
    ldraw.ellipse([426, 166, 464, 204], fill=(190, 242, 100))
    lime = lime.filter(ImageFilter.SMOOTH)
    lime.save(os.path.join(ASSETS_DIR, "lime-juice.jpg"), quality=92)

    # Iced Coffee
    ic = Image.new('RGB', (800, 600), (245, 240, 235))
    icdraw = ImageDraw.Draw(ic)
    for y in range(600):
        t = y / 600
        icdraw.line([(0, y), (800, y)], fill=(int(60 + 30*t), int(45 + 20*t), int(35 + 15*t)))
    # Glass
    icdraw.polygon([(360, 180), (440, 180), (425, 480), (375, 480)], fill=(120, 75, 45))
    # Milk swirl
    icdraw.ellipse([365, 175, 435, 235], fill=(245, 225, 205))
    icdraw.arc([370, 230, 430, 360], 40, 220, fill=(235, 210, 185), width=6)
    ic = ic.filter(ImageFilter.SMOOTH)
    ic.save(os.path.join(ASSETS_DIR, "iced-coffee.jpg"), quality=92)
    print("  Created milo.jpg, lime-juice.jpg, iced-coffee.jpg")

render_beverages()

# 3. Render authentic Sri Lankan Restaurant Storefronts
def render_hotel_storefront(filename, hotel_title, subtitle, tag_color, icon_char):
    w, h = 800, 480
    im = Image.new('RGB', (w, h), (30, 25, 22))
    draw = ImageDraw.Draw(im)

    # Architectural facade background
    for y in range(h):
        t = y / h
        # Warm ambient sunset and evening dining lights
        r = int(45 + 30 * t)
        g = int(32 + 20 * t)
        b = int(25 + 15 * t)
        draw.line([(0, y), (w, y)], fill=(r, g, b))

    # Brick / wood textured storefront walls
    wall_color = (70, 52, 42)
    draw.rectangle([0, 120, w, 440], fill=wall_color)
    # Subtle horizontal wooden panels
    for y in range(130, 440, 26):
        draw.line([(0, y), (w, y)], fill=(55, 40, 32), width=2)

    # Large restaurant display windows with glowing warm interior
    # Left window
    draw.rectangle([60, 210, 280, 400], fill=(255, 225, 175), outline=(40, 30, 24), width=5)
    # Window panes & sill
    draw.line([(170, 210), (170, 400)], fill=(40, 30, 24), width=4)
    draw.line([(60, 305), (280, 305)], fill=(40, 30, 24), width=4)
    # Warm dining tables inside window silhouette
    draw.ellipse([110, 290, 230, 350], fill=(245, 185, 120))

    # Right entrance door with glass panels
    draw.rectangle([520, 190, 740, 440], fill=(254, 235, 190), outline=(40, 30, 24), width=5)
    draw.line([(630, 190), (630, 440)], fill=(40, 30, 24), width=4)
    draw.line([(520, 300), (740, 300)], fill=(40, 30, 24), width=3)

    # Center entrance path / planter boxes with green tropical palms
    draw.rectangle([310, 340, 490, 420], fill=(90, 50, 30))
    # Green foliage
    for px, py in [(330, 320), (370, 310), (410, 305), (450, 315), (470, 325)]:
        draw.ellipse([px-22, py-22, px+22, py+22], fill=(34, 120, 54))
        draw.ellipse([px-16, py-16, px+16, py+16], fill=(50, 160, 75))

    # Striped restaurant awning canopy
    awning_y = 110
    awning_h = 65
    stripe_w = 40
    for i, x in enumerate(range(0, w, stripe_w)):
        col = (234, 88, 12) if i % 2 == 0 else (255, 247, 237)
        draw.polygon([(x, awning_y), (x + stripe_w, awning_y), (x + stripe_w - 8, awning_y + awning_h), (x - 8, awning_y + awning_h)], fill=col)
    # Scalloped valance
    for x in range(0, w, 24):
        draw.chord([x, awning_y + awning_h - 10, x + 24, awning_y + awning_h + 10], 0, 180, fill=(234, 88, 12))

    # Overhanging warm glowing lamps above sign
    for lx in [200, 400, 600]:
        draw.line([(lx, 0), (lx, 50)], fill=(20, 20, 20), width=3)
        draw.ellipse([lx-18, 50, lx+18, 72], fill=(30, 30, 30))
        # Glow
        draw.ellipse([lx-12, 65, lx+12, 85], fill=(255, 230, 130))

    # Main Restaurant Signboard (Grand Wooden / Illuminated board)
    sb_box = [160, 35, 640, 115]
    draw.rectangle(sb_box, fill=(25, 20, 18), outline=(234, 88, 12), width=3)
    draw.rectangle([sb_box[0]+3, sb_box[1]+3, sb_box[2]-3, sb_box[3]-3], outline=(254, 215, 170), width=1)

    f_title = get_font(30, bold=True)
    f_sub = get_font(13, bold=False)

    # Sign text
    draw.text((w/2, 62), hotel_title, fill=(255, 255, 255), font=f_title, anchor="mm")
    draw.text((w/2, 94), subtitle, fill=(254, 215, 170), font=f_sub, anchor="mm")

    # Bottom street pavement
    draw.rectangle([0, 430, w, h], fill=(38, 38, 38))
    for x in range(0, w, 60):
        draw.line([(x, 430), (x, h)], fill=(48, 48, 48), width=1)

    # Open badge overlay on bottom right
    draw.rectangle([560, 415, 760, 455], fill=(21, 128, 61), outline=(255, 255, 255), width=2)
    f_badge = get_font(14, bold=True)
    draw.text((660, 435), "● Accepting Orders", fill=(255, 255, 255), font=f_badge, anchor="mm")

    im = draw_vignette(im, strength=0.25)
    im.save(os.path.join(ASSETS_DIR, filename), quality=92)
    print(f"  Created {filename}")

render_hotel_storefront("hotel-abc.jpg", "ABC RESTAURANT", "Near South Eastern University Main Gate · Rice, Kottu & Short Eats", (234, 88, 12), "🏪")
render_hotel_storefront("hotel-city.jpg", "CITY FOOD CORNER", "University Road, Oluvil · Authentic Biryani, Kottu & Drinks", (37, 99, 235), "🍽️")
render_hotel_storefront("hotel-campus.jpg", "CAMPUS BITES", "Behind SEUSL Library · Student Dining, Meals & Fresh Juices", (217, 119, 6), "🥘")

print("\nAll demo images successfully generated and organized in assets/images!")
