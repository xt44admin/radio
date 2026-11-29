import asyncio
from fastapi import FastAPI, Response
from fastapi.responses import StreamingResponse
app = FastAPI()
clients = set()
task = None
URL = "https://youtube.com/watch?v=3LWMFjRZQ6k"
async def broadcast():
 global task
 try:
  while clients:
   p = await asyncio.create_subprocess_exec("yt-dlp", "--cookies", "/cookies.txt", "--no-cache-dir", "-f", "worst", "--downloader", "ffmpeg", "--downloader-args", "ffmpeg_i:-reconnect 1 -reconnect_streamed 1 -reconnect_delay_max 5 -rw_timeout 10000000 -analyzeduration 1000000 -probesize 32768 ffmpeg_o:-vn -c:a copy -f adts", "-o", "-", URL, stdout=asyncio.subprocess.PIPE)
   try:
    while clients:
     chunk = await p.stdout.read(2048)
     if not chunk: break
     for q in list(clients):
      if q.full(): q.get_nowait()
      q.put_nowait(chunk)
   finally:
    try: p.kill()
    except ProcessLookupError: pass
    await p.wait()
   if clients: await asyncio.sleep(2)
 finally:
  task = None
@app.api_route("/", methods=["GET", "HEAD"])
def home(): return {"listeners": len(clients)}
@app.head("/{name}.aac")
def head(name: str): return Response(media_type="audio/aac")
@app.get("/{name}.aac")
async def stream(name: str):
 global task
 q = asyncio.Queue(maxsize=32)
 clients.add(q)
 if task is None: task = asyncio.create_task(broadcast())
 async def gen():
  try:
   while True: yield await q.get()
  finally: clients.discard(q)
 return StreamingResponse(gen(), media_type="audio/aac", headers={"Cache-Control": "no-store"})
