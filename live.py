import asyncio, shutil, traceback
from fastapi import FastAPI, Response
from fastapi.responses import StreamingResponse
app = FastAPI()
clients = set()
task = None
YOUTUBE_URL = "https://youtube.com/watch?v=3LWMFjRZQ6k"
async def broadcast():
 global task
 print("STEP 1: broadcast started", flush=True)
 try:
  shutil.copy("/etc/secrets/cookies.txt", "/tmp/cookies.txt")
  print("STEP 2: cookies copied", flush=True)
  cmd = ["yt-dlp", "--verbose", "--cookies", "/tmp/cookies.txt", "--extractor-args", "youtube:player_client=tv,web", "--no-check-certificate", "--no-cache-dir", "-f", "worstaudio", "--downloader", "ffmpeg", "--downloader-args", "ffmpeg_o:-vn -c:a copy -f adts", "-o", "-", YOUTUBE_URL]
  p = await asyncio.create_subprocess_exec(*cmd, stdout=asyncio.subprocess.PIPE)
  print("STEP 3: yt-dlp started", flush=True)
  while clients:
   chunk = await p.stdout.read(2048)
   if not chunk:
    print("STEP 4: empty chunk, stream ended", flush=True)
    break
   for q in list(clients):
    if q.full():
     try: q.get_nowait()
     except asyncio.QueueEmpty: pass
    q.put_nowait(chunk)
 except Exception:
  print("ERROR IN BROADCAST:", traceback.format_exc(), flush=True)
 finally:
  try: p.kill()
  except Exception: pass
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
