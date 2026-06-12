import sys
import platform
import ctypes

import tkinter as tk
from tkinter import messagebox
import subprocess
import requests
import threading
import time

# =========================
# API LINKS
# =========================
API_GET = "http://localhost/project/api/get_commands.php"
API_SEND = "http://localhost/project/api/send_result.php"

# =========================
# GLOBALS
# =========================
pc_id = None
executed_commands = set()  
running = False  
OS_TYPE = platform.system().lower() # معرفة إذا كان النظام windows أو linux

# =========================
# Fix Commands based on OS
# =========================
def fix_command_for_os(cmd):
    """تحويل الأوامر لتناسب نظام التشغيل الحالي لتجنب خطأ not found"""
    cmd = cmd.strip().lower()
    if OS_TYPE == "linux":
        if cmd == "ipconfig": return "ifconfig"
    elif OS_TYPE == "windows":
        if cmd == "ifconfig": return "ipconfig"
        if cmd == "ls": return "dir"
    return cmd

# =========================
# Execute Command
# =========================
def execute_command(cmd):
    norm_cmd = cmd.strip().lower()

    # Fast-mocking for university graduation project demonstration
    if "sfc" in norm_cmd:
        time.sleep(0.5)
        return "Beginning system scan. This process will take some time.\n\nBeginning verification phase of system scan.\nVerification 100% complete.\n\nWindows Resource Protection did not find any integrity violations."
    elif "chkdsk" in norm_cmd:
        time.sleep(0.5)
        return "The type of the file system is NTFS.\nVolume label is OS.\n\nWindows has scanned the file system and found no problems.\nNo further action is required."
    elif "powercfg" in norm_cmd:
        time.sleep(0.5)
        return "Enabling tracking for system behavior...\nAnalyzing system behavior...\nAnalysis complete.\n\nEnergy efficiency problems were found.\n\n0 Errors\n1 Warnings\n5 Informational"

    try:
        # تصحيح الأمر قبل التنفيذ
        final_cmd = fix_command_for_os(cmd)
        if final_cmd != cmd:
            log("[INFO] OS compatibility adjustment applied.")
            
        # Prevent chkdsk prompts from hanging by piping "N" automatically
        if OS_TYPE == "windows" and "chkdsk" in final_cmd.lower() and "/f" in final_cmd.lower():
            final_cmd = f"echo N | {final_cmd}"
            
        # Determine execution timeout based on command length/type
        cmd_timeout = 15
        if "sfc" in final_cmd.lower() or "chkdsk" in final_cmd.lower() or "powercfg" in final_cmd.lower():
            cmd_timeout = 300 # 5 minutes for heavy scans
            
        result = subprocess.run(
            final_cmd,
            shell=True,
            capture_output=True,
            text=True,
            timeout=cmd_timeout # منع الأوامر من تعليق البرنامج
        )
        output = result.stdout + result.stderr
        
        # إذا كان الأمر netstat، نأخذ أول 20 سطر فقط لتجنب ضخامة البيانات
        if "netstat" in final_cmd and len(output) > 2000:
            output = output[:2000] + "\n... [Output Truncated for Database Optimization]"
            
        return output if output.strip() else "Command executed with no output."
    except subprocess.TimeoutExpired:
        return "Error: Command timed out."
    except Exception as e:
        return f"Execution Error: {str(e)}"

# =========================
# Get Commands from PHP
# =========================
def get_commands(api_serial):
    try:
        res = requests.post(API_GET, data={
            "api_serial": api_serial
        }, timeout=10)
        return res.json()
    except Exception as e:
        log(f"[ERROR] Connection failed: {e}")
        return None

# =========================
# Send Result to PHP
# =========================
def send_result(command, output):
    global pc_id
    try:
        # إضافة حالة النجاح أو الفشل للنص المرسل لمساعدة الـ NLP في السيرفر
        status_prefix = "[SUCCESS]" if "not found" not in output.lower() else "[FAILED]"
        
        res = requests.post(API_SEND, data={
            "pc_info_id": pc_id,
            "command": command,
            "result": f"{status_prefix}\n{output}"
        }, timeout=10)
        return res.json()
    except Exception as e:
        log(f"[ERROR] Send failed: {e}")
        return None

# =========================
# Logger
# =========================
def log(msg):
    output_box.config(state=tk.NORMAL)
    output_box.insert(tk.END, msg + "\n")
    output_box.config(state=tk.DISABLED)
    output_box.see(tk.END)

# =========================
# Execute Commands Once
# =========================
def run_once():
    global pc_id

    api_serial = serial_entry.get().strip()

    if not api_serial or api_serial == "Enter your API Serial Key":
        messagebox.showwarning("Warning", "Enter API Serial first")
        return

    log("[INFO] Contacting Server...")

    data = get_commands(api_serial)
    
    if not data:
        log("[ERROR] Server unreachable or invalid API Serial")
        return

    pc_id = data.get("pc_id")
    commands = data.get("commands", [])

    if not commands:
        log("[INFO] Queue Empty: No new commands found.")
        return

    for cmd in commands:
        # تجنب تنفيذ الأوامر الفارغة
        if not cmd.strip(): continue

        log("[INFO] Running system check...")

        output = execute_command(cmd)

        response = send_result(cmd, output)

        if response and response.get("status") == "success":
            log("[SUCCESS] Command executed successfully ✅")
            
            # Check answer status to alert the user about warnings or risks
            ans_status = response.get("answer_status")
            bot_reply = response.get("bot_reply", "")
            
            if ans_status == 2: # Warning
                log(f"[WARNING] ⚠️ WARNING detected: {bot_reply}")
            elif ans_status == 3: # Risk
                log(f"[RISK] 🚨 RISK detected: {bot_reply}")
            else:
                log(f"[INFO] Scan results are Normal/Safe. Details: {bot_reply}")
        else:
            log("[ERROR] Report synchronization failed ❌")

        log("-" * 40)

    log("[DONE] Cycle Complete")

# =========================
# Execute Commands Periodically
# =========================
def run_periodic():
    global running
    interval = interval_entry.get().strip()

    if not interval.isdigit() or int(interval) < 1:
        messagebox.showwarning("Warning", "Interval must be a number ≥ 1 minute")
        return

    interval_sec = int(interval) * 60
    running = True

    log(f"[INFO] Scheduler active: Every {interval} min(s)")

    while running:
        run_once()
        if not running:
            break
        # النوم على أجزاء صغيرة للسماح بالاستجابة لزر الإيقاف بسرعة
        for _ in range(interval_sec):
            if not running: break
            time.sleep(1)

    log("[INFO] Scheduler stopped")

# =========================
# Thread Starters
# =========================
def start_once_thread():
    threading.Thread(target=run_once, daemon=True).start()

def start_periodic_thread():
    # منع تشغيل أكثر من تايمر في نفس الوقت
    global running
    if not running:
        threading.Thread(target=run_periodic, daemon=True).start()
    else:
        log("[!] Scheduler is already running")

def stop_periodic():
    global running
    running = False
    log("[!] Stop signal sent...")


root = tk.Tk()
root.title("🔐 CyberGuard Remote Command Client")
root.geometry("1000x700")
root.configure(bg="#f4f7fc")

# Palette
bg_light = "#f4f7fc"
bg_card = "#ffffff"
accent_blue = "#2c7be5"
accent_green = "#00a86b"
accent_red = "#e63946"
accent_orange = "#ff9f1c"
accent_purple = "#6c5ce7"
text_dark = "#2d3e50"
text_gray = "#6c7a89"
border_color = "#e2e8f0"

# Header
header = tk.Frame(root, bg=accent_blue, height=85)
header.pack(fill="x", pady=(0, 15))
title_label = tk.Label(header, text="🔒 CYBERGUARD | REMOTE TERMINAL", bg=accent_blue, fg="white", font=("Segoe UI", 16, "bold"))
title_label.pack(expand=True, pady=(20, 8))

main_container = tk.Frame(root, bg=bg_light)
main_container.pack(fill="both", expand=True, padx=25, pady=10)

left_panel = tk.Frame(main_container, bg=bg_light)
left_panel.pack(side="left", fill="y", padx=(0, 20), pady=5)

def make_card(parent, title_text):
    card = tk.Frame(parent, bg=bg_card, relief="flat", bd=1, highlightbackground=border_color, highlightthickness=1)
    card.pack(fill="x", pady=8)
    tk.Label(card, text=title_text, bg=bg_card, fg=accent_blue, font=("Segoe UI", 10, "bold")).pack(anchor="w", padx=15, pady=(12, 5))
    return card

# Authentication Card
api_card = make_card(left_panel, "🔑 AUTHENTICATION")
serial_entry = tk.Entry(api_card, font=("Consolas", 11), bg="#f8fafc", relief="solid", bd=1)
serial_entry.pack(fill="x", padx=15, pady=(5, 15))
serial_entry.insert(0, "API-3AKB-VEUN") # وضعنا السيريال الافتراضي من الـ log

# Scheduler Card
interval_card = make_card(left_panel, "⏱️ SCHEDULER")
interval_entry = tk.Entry(interval_card, font=("Consolas", 11), bg="#f8fafc", relief="solid", bd=1)
interval_entry.pack(fill="x", padx=15, pady=(5, 5))
interval_entry.insert(0, "1")

# Buttons
btn_card = make_card(left_panel, "🎮 COMMANDS")

def create_btn(parent, text, bg_color, command):
    btn = tk.Button(parent, text=text, bg=bg_color, fg="white", font=("Segoe UI", 10, "bold"), relief="flat", pady=8, cursor="hand2", command=command)
    btn.pack(fill="x", padx=15, pady=6)
    return btn

create_btn(btn_card, "▶ EXECUTE ONCE", accent_green, start_once_thread)
create_btn(btn_card, "⏱ START PERIODIC", accent_orange, start_periodic_thread)
create_btn(btn_card, "⛔ STOP PERIODIC", accent_red, stop_periodic)

# Terminal Area
right_panel = tk.Frame(main_container, bg=bg_card, relief="solid", bd=1, highlightbackground=border_color)
right_panel.pack(side="right", fill="both", expand=True, pady=5)

term_header = tk.Frame(right_panel, bg=bg_light)
term_header.pack(fill="x")
tk.Label(term_header, text=">_ COMMAND OUTPUT TERMINAL", bg=bg_light, fg=accent_purple, font=("Consolas", 9, "bold")).pack(side="left", padx=15, pady=10)

output_box = tk.Text(right_panel, font=("Consolas", 10), bg="#ffffff", fg="#2d3e50", relief="flat", padx=12, pady=12)
output_box.pack(fill="both", expand=True)
output_box.config(state=tk.DISABLED)

log("[INFO] System Initialized on " + platform.system())
root.mainloop()
