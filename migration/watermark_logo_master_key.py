"""Filigrane logo Master Key (propriétaire, 20/12/2026) : logo original en blanc, en bas à gauche,
sur un cartouche flouté (verre dépoli). WebP 1600 px.
Usage : python3 migration/watermark_logo_master_key.py masterkey_logo.png entree.jpg sortie.webp
Logo : https://www.masterkey.ma/wp-content/uploads/2025/10/masterkey_logo.png"""
import sys
from PIL import Image, ImageFilter, ImageDraw
LOGO=Image.open(sys.argv[1]).convert('RGBA')
a=LOGO.split()[3]; bb=a.getbbox(); LOGO=LOGO.crop(bb); a=LOGO.split()[3]
WHITE=Image.new('RGBA',LOGO.size,(255,255,255,0)); WHITE.putalpha(a)
def mark(im, maxw=1600):
    im=im.convert('RGB'); im.thumbnail((maxw,maxw), Image.LANCZOS); W,H=im.size
    lw=int(W*0.38) if H>W else int(min(W,H*1.5)*0.24); lh=int(lw*WHITE.height/WHITE.width)  # portrait: larger share of the width
    logo=WHITE.resize((lw,lh),Image.LANCZOS)
    px,py=int(lw*0.16),int(lh*0.55); bw,bh=lw+2*px,lh+2*py
    mx=int(W*0.08) if W>H else int(W*0.04); my=int(H*0.045) if W>H else int(H*0.03); x0,y0=mx,H-my-bh  # bottom-left, clear of card crop and badges
    box=(x0,y0,x0+bw,y0+bh)
    region=im.crop(box).filter(ImageFilter.GaussianBlur(max(8,bw//30)))
    region=Image.blend(region,Image.new('RGB',region.size,(10,14,24)),0.35)
    mask=Image.new('L',(bw,bh),0); ImageDraw.Draw(mask).rounded_rectangle((0,0,bw-1,bh-1),radius=bh//5,fill=255)
    im.paste(region,box[:2],mask)
    out=im.convert('RGBA')
    l2=logo.copy(); l2.putalpha(l2.split()[3].point(lambda v:int(v*0.88)))
    out.alpha_composite(l2,(x0+px,y0+py))
    return out.convert('RGB')
if __name__=='__main__':
    out=mark(Image.open(sys.argv[2]))
    out.save(sys.argv[3],"WEBP",quality=82,method=6) if sys.argv[3].endswith(".webp") else out.save(sys.argv[3],quality=88)
