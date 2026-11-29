FROM python:3.11-slim
COPY --from=denoland/deno:bin /deno /usr/local/bin/deno
RUN apt-get update && apt-get install -y --no-install-recommends ffmpeg && rm -rf /var/lib/apt/lists/*
RUN pip install --no-cache-dir --upgrade fastapi uvicorn "yt-dlp[default]"
COPY live.py cookies.txt /
CMD ["uvicorn", "live:app", "--host", "0.0.0.0", "--port", "10000"]
