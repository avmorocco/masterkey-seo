# Controle de la page « Our Work » sur le site en ligne (lecture seule, sans connexion, une demande toutes les 2,3 s)
# python3 controle-en-ligne.py                    le vrai site, environ 4 minutes
# python3 controle-en-ligne.py http://127.0.0.1:8080 0    une copie locale
import re,html,json,subprocess,sys,time
R='https://www.masterkey.ma'; B=sys.argv[1] if len(sys.argv)>1 else R; D=float(sys.argv[2]) if len(sys.argv)>2 else 2.3
UA='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'
bad=[]; n=0
def get(u):
    global n; n+=1; time.sleep(D)
    r=subprocess.run(['curl','-s','-m','45','-A',UA,'-w','\n%{http_code} %{time_total}',u],capture_output=True,text=True,errors='replace').stdout
    b,c=r.rsplit('\n',1); return int(c.split()[0]),b,float(c.split()[1])
def g(rx,b):
    m=re.search(rx,b,re.S); return re.sub(r'\s+',' ',html.unescape(re.sub(r'<[^>]+>','',m.group(1)))).strip() if m else ''
Q='["\']?'; ROB=r'<meta name='+Q+r'robots'+Q+r' content='+Q+r'([^"\'>]*)'; DES=r'<meta name="description" content="([^"]*)"'
CS={}
def styles(b):
    out=''.join(re.findall(r'<style[^>]*>(.*?)</style>',b,re.S))
    for t in re.findall(r'<link[^>]*>',b):
        h=re.search(r'href=["\']([^"\']+)',t)
        if not re.search(r'rel=["\']stylesheet',t) or not h or not h.group(1).startswith(B): continue
        u=html.unescape(h.group(1))
        if u not in CS: CS[u]=get(u)[1]
        out+=CS[u]
    return out
def menu(b): return bool(re.search(r'max-width: ?1299px\) ?\{\s*\.main-wrapper ?> ?header',styles(b)))
def main(b): return b[b.index('<div id="primary"'):b.index('<footer')]
# Titres, descriptions et H1 des deux grilles avant la mise en ligne : ils ne doivent pas changer.
old={
 "en": {
  "titre": "Our Work: Events Produced in Marrakech | Master Key",
  "description": "Weddings, corporate events and conferences produced by Master Key in Marrakech and across Morocco: sound, lighting, LED screens and staging.",
  "h1": "Our Work"
 },
 "fr": {
  "titre": "Nos Réalisations : Événements à Marrakech | Master Key",
  "description": "Mariages, événements d'entreprise et conférences réalisés par Master Key à Marrakech et au Maroc : son, lumière, écrans LED et scène.",
  "h1": "Nos Réalisations"
 }
}; pages={}; t=[]
for l,p in (('en','/our-work/'),('fr','/fr/nos-realisations/')):
    s,b,w=get(B+p); t.append(w)
    if s!=200 or 'mkow-grid' not in b: bad.append((p,'grille absente',s)); continue
    m=main(b); us=list(dict.fromkeys(re.findall(r'href="(%s/(?:our-work|fr/nos-realisations)/[a-z0-9-]+/)"'%re.escape(B),m))); pages[l]=us
    if len(us)!=23: bad.append((p,'projets',len(us)))
    if 'noindex' in g(ROB,b): bad.append((p,'grille en noindex'))
    now={'titre':g(r'<title>(.*?)</title>',b),'description':g(DES,b),'h1':g(r'<h1[^>]*>(.*?)</h1>',b)}
    if B==R:
        for k,v in now.items():
            if v!=old[l][k]: bad.append((p,k+' change',old[l][k],v))
    if m.count('<h1')!=1: bad.append((p,'h1',m.count('<h1')))
    if 'mkow-names' not in m: bad.append((p,'ligne des noms absente'))
    if not menu(b): bad.append((p,'correction du menu absente'))
    if re.search(r'(Warning|Notice|Deprecated|Fatal error)</b>:|Fatal error:',b): bad.append((p,'message PHP'))
    # Le style et le script de la page sont-ils bien charges ? (LiteSpeed les regroupe sous un autre nom)
    css=styles(b)
    js=re.findall(r'<script[^>]*id=["\']mkow-js["\'][^>]*src=["\']([^"\']+)|<script[^>]*src=["\']([^"\']+)["\'][^>]*id=["\']mkow-js["\']',b); js=html.unescape(''.join(js[0])) if js else ''
    sj,bj,_=get(js) if js else (0,'',0); ok_css='.mkow-grid' in css; print('style de la page',ok_css,'| script',sj,js.replace(B,'')[:70])
    if not ok_css: bad.append((p,'style absent'))
    if sj!=200 or 'mkow' not in bj: bad.append((p,'script absent',sj))
    print(p,s,'| projets',len(us),'|',now,'| robots',g(ROB,b)[:60],'|',round(len(b)/1024),'Ko |',round(w,2),'s',flush=True)
allu=pages.get('en',[])+pages.get('fr',[]); T={}; H=0
for u in allu:
    s,b,w=get(u); t.append(w); l='fr' if '/fr/' in u else 'en'
    if s!=200 or '<div id="primary"' not in b: bad.append((u,'statut',s)); continue
    m=main(b); ti=g(r'<title>(.*?)</title>',b); T.setdefault((l,ti),[]).append(u)
    if not ti or len(ti)>68: bad.append((u,'titre',ti))
    if not 40<=len(g(DES,b))<=156: bad.append((u,'description',g(DES,b)))
    if m.count('<h1')!=1: bad.append((u,'h1',m.count('<h1')))
    if 'noindex' not in g(ROB,b): bad.append((u,'visible par Google sans relecture'))
    if not re.search(r'<html[^>]*lang="%s'%l,b): bad.append((u,'langue'))
    hl=re.findall(r'<link rel="alternate" href="([^"]+)" hreflang="(\w+)"',b)
    if len(hl)!=2 or not all(x[0] in allu for x in hl): bad.append((u,'hreflang',hl))
    k=len(re.findall(r'data-fancybox="mkow-photos"',m)); H+=k
    if not k: bad.append((u,'aucune photo'))
    if re.search(r'(Warning|Notice|Deprecated|Fatal error)</b>:|Fatal error:',b): bad.append((u,'message PHP'))
for k,v in T.items():
    if len(v)>1: bad.append(('titre en double',k,v))
print('fiches lues',len(allu),'| photos',H,'(attendu 528) | reponse moyenne',round(sum(t)/len(t),2),'s, max',round(max(t),2),'s',flush=True)
if H!=528: bad.append(('photos',H))
for p in (['/','/fr/','/contact-us/','/fr/contact/','/fr/mariages/','/corporate-event/'] if B==R else ['/','/fr/accueil/']):
    s,b,w=get(B+p); k=menu(b); ok=s==200 and k and not re.search(r'Fatal error:',b)
    if not ok: bad.append((p,'autre page',s,k))
    print(p,s,'menu corrige' if k else 'menu NON corrige',flush=True)
s,b,_=get(B+'/sitemap_index.xml'); sm=re.findall(r'<loc>([^<]+)</loc>',b)
if B==R and any('realisation' in x.split('/')[-1] for x in sm): bad.append(('sitemap','les fiches y sont deja',[x for x in sm if 'realisation' in x]))
print('sitemap',s,[x.split('/')[-1] for x in sm])
print('demandes',n,'| PROBLEMES',len(bad)); [print('  ',x) for x in bad[:40]]
