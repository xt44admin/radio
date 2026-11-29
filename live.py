import asyncio, shutil
from fastapi import FastAPI, Response
from fastapi.responses import StreamingResponse
app = FastAPI()
clients = set()
task = None
YOUTUBE_URL = "https://youtube.com/watch?v=3LWMFjRZQ6k"
async def broadcast():
 global task
 shutil.copy("/etc/secrets/cookies.txt", "/tmp/cookies.txt")
 cmd = f'(yt-dlp --cookies /tmp/cookies.txt --extractor-args "youtube:player_client=tv,web" --no-check-certificate --no-cache-dir -f "worstaudio[ext=m4a]/bestaudio" -o - "{YOUTUBE_URL}" 2>/tmp/yt.log) | ffmpeg -fflags nobuffer -flags low_delay -i pipe:0 -vn -c:a copy -f adts pipe:1'
 p = await asyncio.create_subprocess_shell(cmd, stdout=asyncio.subprocess.PIPE, stderr=asyncio.subprocess.PIPE)
 async def log_err():
  while True:
   line = await p.stderr.readline()
   if not line: break
   print("FFMPEG_LOG:", line.decode(errors="ignore").strip(), flush=True)
 asyncio.create_task(log_err())
 try:
  while clients:
   chunk = await p.stdout.read(2048)
   if not chunk: break
   for q in list(clients):
    if q.full():
     try: q.get_nowait()
     except asyncio.QueueEmpty: pass
    q.put_nowait(chunk)
 finally:
  try:
   with open("/tmp/yt.log") as f: print("YTDLP_LOG:", f.read(), flush=True)
  except Exception: pass
  try: p.kill()
  except ProcessLookupError: pass
  await p.wait()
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
