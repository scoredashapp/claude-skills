from PIL import Image
import numpy as np, os
im=Image.open('assets/sheet.webp').convert('RGBA')
os.makedirs('assets/a',exist_ok=True)
B={
'vine':(8,0,78,425),'redstrip':(78,0,135,425),'thinstrip':(140,0,195,425),
'hdiv1':(205,0,742,66),'hdiv2':(218,68,732,141),'hdiv3':(220,142,730,195,[(220,172,420,196)]),
'arch':(196,168,390,414),'circle':(388,212,590,418),'rect':(584,178,746,414),
'boxclosed':(742,0,932,194),'boxopen':(748,196,932,404),
'lantern1':(936,0,1034,242),'lantern2':(1036,0,1125,296),
'bells':(936,258,1106,432,[(1062,0,1125,296)]),
'envclosed':(6,440,206,608),'envopen':(224,416,410,558),
'scroll':(432,424,676,668),'mandap':(200,562,420,742,[(196,560,222,590)]),
'branch':(676,398,928,568,[(870,428,1010,525),(880,522,1000,615),(756,492,884,600)]),'lotus':(874,426,1008,518),'hibiscus':(760,498,880,594),
'rose':(882,522,986,612),'trident':(996,426,1114,618),'garland':(680,570,894,668,[(756,560,862,594),(872,606,894,668)]),
'diya':(870,610,972,712),'cornerl':(6,624,146,744),'cornerr':(980,624,1121,744),'hdiv4':(448,668,834,742),
}
for name,v in B.items():
    x0,y0,x1,y1=v[:4]
    c=im.crop((x0,y0,x1,y1))
    arr=np.array(c)
    for (ex0,ey0,ex1,ey1) in (v[4] if len(v)>4 else []):
        arr[max(0,ey0-y0):max(0,ey1-y0),max(0,ex0-x0):max(0,ex1-x0),3]=0
    from collections import deque
    m=arr[:,:,3]>25
    k=2;h,w=m.shape;g=m[:h//k*k,:w//k*k].reshape(h//k,k,w//k,k).any(axis=(1,3))
    gd=g.copy()
    for _ in range(2):
        t=gd.copy();t[1:]|=gd[:-1];t[:-1]|=gd[1:];t[:,1:]|=gd[:,:-1];t[:,:-1]|=gd[:,1:];gd=t
    lab=np.zeros(g.shape,int);sizes={};n=0
    for y in range(g.shape[0]):
        for x in range(g.shape[1]):
            if gd[y,x] and not lab[y,x]:
                n+=1;q=deque([(y,x)]);lab[y,x]=n;c0=0
                while q:
                    cy,cx=q.popleft();c0+=g[cy,cx]
                    for dy,dx in((1,0),(-1,0),(0,1),(0,-1)):
                        ny,nx=cy+dy,cx+dx
                        if 0<=ny<g.shape[0] and 0<=nx<g.shape[1] and gd[ny,nx] and not lab[ny,nx]:
                            lab[ny,nx]=n;q.append((ny,nx))
                sizes[n]=c0
    big=max(sizes.values());keep=[i for i,s_ in sizes.items() if s_>=0.5*big]
    keepmask=np.isin(lab,keep).repeat(k,0).repeat(k,1)
    full=np.zeros((h,w),bool);full[:keepmask.shape[0],:keepmask.shape[1]]=keepmask
    arr[~full,3]=0
    ys,xs=np.where(arr[:,:,3]>25)
    c=Image.fromarray(arr).crop((xs.min(),ys.min(),xs.max()+1,ys.max()+1))
    c.save(f'assets/a/{name}.webp',quality=92,method=6)
    print(name,c.size)
