# Logo di contemporaryart.app (originale: marchio a pixel + nome) e tre copertine anni '80 con il logo.
# Colori del sito: nero #0b0b0b, blu Klein #002fa7. Nessuna opera di nessun artista.
from PIL import Image, ImageDraw, ImageFont
NERO=(11,11,11); BLU=(0,47,167); BIANCO=(255,255,255)
FONT='/usr/share/fonts/opentype/inter/Inter-SemiBold.otf'
def marchio(lato, colore, celle=5):
    # 5x5 a pixel: forma a "C" con un quadrato pieno in alto a destra (come una finestra che si apre)
    schema=["01111","11000","10000","11000","01111"]
    cella=lato//celle
    img=Image.new('RGBA',(cella*celle,cella*celle),(0,0,0,0)); d=ImageDraw.Draw(img)
    for y,riga in enumerate(schema):
        for x,c in enumerate(riga):
            if c=='1': d.rectangle([x*cella,y*cella,(x+1)*cella-1,(y+1)*cella-1],fill=colore)
    d.rectangle([4*cella,0,5*cella-1,cella-1],fill=colore)   # quadrato in alto a destra
    return img
def logo(colore_testo, colore_marchio, nome):
    f=ImageFont.truetype(FONT,64)
    testo=ImageDraw.Draw(Image.new('RGBA',(10,10))).textbbox((0,0),'contemporaryart.app',font=f)
    h=max(96, testo[3]-testo[1])
    m=marchio(h, colore_marchio)
    w=m.width+28+(testo[2]-testo[0])
    img=Image.new('RGBA',(w,h+8),(0,0,0,0))
    img.paste(m,(0,4),m)
    d=ImageDraw.Draw(img)
    d.text((m.width+28,4-testo[1]+ (h-(testo[3]-testo[1]))//2),'contemporaryart.app',font=f,fill=colore_testo)
    img.save(nome,optimize=True)
    return img
logo(NERO,BLU,'logo-nero.png')
logo(BIANCO,(255,212,0),'logo-bianco.png')
logo_b=Image.open('logo-bianco.png')

PAL=[(0,47,167),(178,60,255),(255,40,80),(255,212,0),(255,120,40),(31,107,255),(244,244,244),(11,11,11)]
W,H,S=80,45,15
def tavola(motivo):
    g=Image.new('RGB',(W,H)); d=g.load()
    for y in range(H):
        for x in range(W):
            d[x,y]=motivo(x,y)
    return g.resize((W*S,H*S),Image.NEAREST)
def tramonto(x,y):           # cielo a bande, sole a strisce, terra a griglia
    if y<24:
        return PAL[[0,5,1,2,4][min(4,y//5)]]
    if (x-40)**2+(y-24)**2<=196:
        return PAL[3] if (y-24)%3!=2 or y<27 else PAL[2]
    if y>=24 and (y-24)%2==0: return PAL[1]
    return NERO if (x%8!=0) else PAL[5]
def geometrico(x,y):
    c=((x//8)+(y//8))%3
    if (x-40)**2+(y-22)**2<=(14*14): return PAL[3]
    if abs(x-14)<=7 and abs(y-30)<=7: return PAL[2]
    return [PAL[0],PAL[1],PAL[5]][c]
def concentrico(x,y):
    r=max(abs(x-40),abs(y-22))
    return [PAL[0],PAL[3],PAL[2],PAL[6],PAL[1],PAL[4]][(r//4)%6]
def copertina(motivo,nome):
    base=tavola(motivo).convert('RGB').resize((1200,675),Image.NEAREST)
    pannello=Image.new('RGB',(logo_b.width+64,logo_b.height+48),NERO)
    base.paste(pannello,(40,675-pannello.height-40))
    base.paste(logo_b,(40+32,675-pannello.height-40+24),logo_b)
    base.save(nome+'.png',optimize=True,colors=64)
    base.save(nome+'.webp',quality=70,method=6)
def scalini(x,y):            # diagonali a gradini: la serie «Artisti»
    c=((x//5)+(y//5))%6
    if 52<=x<=66 and 6<=y<=20 and (x-59)**2+(y-13)**2<=49: return PAL[6]
    return [PAL[0],PAL[1],PAL[2],PAL[3],PAL[4],PAL[5]][c]
copertina(geometrico,'copertina-kandinsky')
copertina(concentrico,'copertina-merz')
copertina(tramonto,'copertina-investire')
copertina(scalini,'copertina-artisti')
