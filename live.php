import asyncio
from fastapi import FastAPI, Response
from fastapi.responses import StreamingResponse

app = FastAPI()
clients = set()
task = None

YOUTUBE_URL = "https://youtube.com/watch?v=3LWMFjRZQ6k"

async def broadcast():
    global task
    # Pipe yt-dlp audio stream directly into ffmpeg to remux as ADTS AAC without re-encoding
    cmd = (
        f"yt-dlp -f 233 -o - {YOUTUBE_URL} | "
        "ffmpeg -fflags nobuffer -flags low_delay -i pipe:0 "
        "-vn -c:a copy -f adts pipe:1"
    )
    
    p = await asyncio.create_subprocess_shell(
        cmd,
        stdout=asyncio.subprocess.PIPE,
        stderr=asyncio.subprocess.DEVNULL
    )
    
    try:
        while clients:
            chunk = await p.stdout.read(2048)
            if not chunk:
                break
            for q in list(clients):
                if q.full():
                    try:
                        q.get_nowait()
                    except asyncio.QueueEmpty:
                        pass
                q.put_nowait(chunk)
    finally:
        try:
            p.kill()
        except ProcessLookupError:
            pass
        await p.wait()
        task = None

@app.api_route("/", methods=["GET", "HEAD"])
def home():
    return {"listeners": len(clients)}

@app.head("/{name}.aac")
def head(name: str):
    return Response(media_type="audio/aac")

@app.get("/{name}.aac")
async def stream(name: str):
    global task
    q = asyncio.Queue(maxsize=32)
    clients.add(q)
    if task is None:
        task = asyncio.create_task(broadcast())

    async def gen():
        try:
            while True:
                yield await q.get()
        finally:
            clients.discard(q)

    return StreamingResponse(
        gen(),
        media_type="audio/aac",
        headers={"Cache-Control": "no-store"}
    )
