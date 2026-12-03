# Watermark 2026-12: "MASTER KEY AV" centered, large, soft (blurred) and semi-transparent.
import sys,os
from PIL import Image,ImageDraw,ImageFont,ImageFilter
def mark(im):
    im=im.convert('RGB'); im.thumbnail((1600,1600),Image.LANCZOS); W,H=im.size
    t='MASTER KEY AV'; fs=int(W*0.09)
    fnt=ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',fs)
    ov=Image.new('RGBA',im.size,(0,0,0,0)); d=ImageDraw.Draw(ov); b=d.textbbox((0,0),t,font=fnt)
    x,y=(W-(b[2]-b[0]))//2-b[0],(H-(b[3]-b[1]))//2-b[1]
    d.text((x,y),t,font=fnt,fill=(255,255,255,95),stroke_width=max(1,fs//40),stroke_fill=(0,0,0,40))
    ov=ov.filter(ImageFilter.GaussianBlur(max(1.5,fs/45)))
    return Image.alpha_composite(im.convert('RGBA'),ov).convert('RGB')
if __name__=='__main__':
    src,out=sys.argv[1],sys.argv[2]; mark(Image.open(src)).save(out,'WEBP',quality=80,method=6)
