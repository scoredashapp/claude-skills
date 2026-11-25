from PIL import Image
import numpy as np, os
from collections import deque
im=Image.open('assets/sheet.webp').convert('RGBA')
os.makedirs('assets/a',exist_ok=True)
B={
'envclosed':(8,12,305,376),'envopen':(312,0,588,336),'frame':(596,4,856,340),'arch':(866,2,1114,334),
'flute':(6,376,244,494),'feather':(254,348,376,530),
'lantern1':(380,346,434,518),'lantern2':(434,346,481,486),'lantern3':(477,346,531,518),
'branch':(534,346,682,480),'bouquet':(289,536,433,662),
'peacockl':(10,486,154,740),'peacockr':(186,486,320,706),
'diyalotus':(600,406,753,510),'diyabrass':(759,403,871,510),
'bell':(887,353,969,498),'moon':(971,349,1119,496),'flag':(1007,489,1123,664),
'gazebo':(830,516,1012,732),'waterfall':(583,560,822,730),
'hdiv1':(406,510,724,578),'hdiv2':(441,585,684,613),'hdiv3':(160,692,548,744),'lotus':(418,616,580,696),
}
ERASE={'hdiv3':[(160,688,325,702)],'branch':[(598,436,684,482)],'diyabrass':[(832,400,872,418)],'peacockr':[(186,694,320,708)],'flag':[(1060,489,1123,506)]}
def comp_keep(arr,frac=.35):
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
    big=max(sizes.values());keep=[i for i,s_ in sizes.items() if s_>=frac*big]
    km=np.isin(lab,keep).repeat(k,0).repeat(k,1)
    full=np.zeros((h,w),bool);full[:km.shape[0],:km.shape[1]]=km
    return full
def trim(arr):
    ys,xs=np.where(arr[:,:,3]>25)
    return arr[ys.min():ys.max()+1,xs.min():xs.max()+1]
for name,(x0,y0,x1,y1) in B.items():
    arr=np.array(im.crop((x0,y0,x1,y1)))
    for (a,b,c,d) in ERASE.get(name,[]):
        arr[max(0,b-y0):max(0,d-y0),max(0,a-x0):max(0,c-x0),3]=0
    arr[arr[:,:,3]<=12,3]=0
    full=comp_keep(arr)
    arr[~full,3]=0
    arr=trim(arr)
    Image.fromarray(arr).save(f'assets/a/{name}.webp',quality=92,method=6)
    print(name,arr.shape[1],arr.shape[0])
