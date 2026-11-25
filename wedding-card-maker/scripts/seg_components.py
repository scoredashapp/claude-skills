import numpy as np
from PIL import Image
from collections import deque
im=Image.open('/Users/gulashankumarsony/Desktop/new card /assets/sheet.webp').convert('RGBA')
a=np.array(im)[:,:,3]
print('alpha stats',np.unique(a)[:5], (a>128).mean())
m=a>40
k=4
H,W=m.shape
g=m[:H//k*k,:W//k*k].reshape(H//k,k,W//k,k).any(axis=(1,3))
# dilate by 3 cells
for _ in range(3):
    g2=g.copy()
    g2[1:]|=g[:-1];g2[:-1]|=g[1:];g2[:,1:]|=g[:,:-1];g2[:,:-1]|=g[:,1:]
    g=g2
lab=np.zeros(g.shape,int);n=0;boxes=[]
for y in range(g.shape[0]):
  for x in range(g.shape[1]):
    if g[y,x] and not lab[y,x]:
      n+=1;q=deque([(y,x)]);lab[y,x]=n;ys=[y];xs=[x]
      while q:
        cy,cx=q.popleft()
        for dy,dx in((1,0),(-1,0),(0,1),(0,-1)):
          ny,nx=cy+dy,cx+dx
          if 0<=ny<g.shape[0] and 0<=nx<g.shape[1] and g[ny,nx] and not lab[ny,nx]:
            lab[ny,nx]=n;q.append((ny,nx));ys.append(ny);xs.append(nx)
      boxes.append((min(xs)*k,min(ys)*k,max(xs)*k+k,max(ys)*k+k))
for i,b in enumerate(sorted(boxes,key=lambda b:(b[1]//150,b[0]))):
    print(i,b,b[2]-b[0],b[3]-b[1])
