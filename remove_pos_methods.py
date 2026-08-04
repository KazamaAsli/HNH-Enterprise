#!/usr/bin/env python3
"""Remove retired restaurant-POS methods from Authentication.php (HNH ERP cleanup)."""
import io
import re
import subprocess
import sys

PATH = "application/controllers/Authentication.php"

METHODS = [
    "customer_panel",
    "customer_panel_data",
    "get_all_information_of_a_sale",
    "checkQty",
    "is_online",
    "selectedKitchenPrinting",
    "setCloseSaleEndOfDay",
    "remove_kitchen_data",
    "getOutlets",
    "add_reservation",
    "setTableDesign",
    "updateTableLoyoutBG",
    "getTableDesign",
    "changeReservation",
    "removeReservation",
    "getReservations",
    "reservationSetting",
    "hst",
    "remove_item_checking",
    "sortingCategory",
    "setPickupClose",
    "order_display_screen",
    "logout_online_order",
    "backtomainpage",
    "reservation",
    "get_prom_details",
    "sortingPayment",
    "printSaleBillByAjax",
    "printSaleByAjax",
    "qr_code_invoice",
    "put_customer_panel_data",
    "order_display_screen_data",
]

METHOD_RE = re.compile(
    r"^\s*(?:public|private|protected)\s+function\s+([A-Za-z_][A-Za-z0-9_]*)\s*\("
)

with io.open(PATH, "r", encoding="utf-8") as fh:
    lines = fh.readlines()

removed = []
out = []
i = 0
n = len(lines)
while i < n:
    m = METHOD_RE.match(lines[i])
    if m and m.group(1) in METHODS:
        name = m.group(1)
        # string-aware brace scan to find the end of this method
        depth = 0
        j = i
        start_found = False
        while j < n:
            line = lines[j]
            # crude string/comment awareness
            s = 0
            e = len(line)
            # strip line comments
            idx = line.find("//")
            if idx != -1:
                e = idx
            # handle block comments minimally (assume none span method braces at start)
            body = line[s:e]
            in_sq = False
            in_dq = False
            k = 0
            while k < len(body):
                ch = body[k]
                if in_sq:
                    if ch == "\\":
                        k += 2
                        continue
                    if ch == "'":
                        in_sq = False
                    k += 1
                    continue
                if in_dq:
                    if ch == "\\":
                        k += 2
                        continue
                    if ch == '"':
                        in_dq = False
                    k += 1
                    continue
                if ch == "'":
                    in_sq = True
                elif ch == '"':
                    in_dq = True
                elif ch == "{":
                    depth += 1
                elif ch == "}":
                    depth -= 1
                    if depth == 0 and start_found and j > i:
                        break
                k += 1
            if depth == 0 and start_found and j > i:
                break
            if not start_found:
                start_found = True
            j += 1
        if j >= n:
            # fallback: no closing brace found; abort to avoid corrupting the file
            print("ABORT: could not find end of method %s at line %d" % (name, i + 1))
            sys.exit(2)
        removed.append((name, i + 1, j + 1))
        i = j + 1
        continue
    out.append(lines[i])
    i += 1

# remove the Sale_model load in __construct
cleaned = []
for line in out:
    if "$this->load->model('Sale_model');" in line:
        continue
    cleaned.append(line)

with io.open(PATH, "w", encoding="utf-8", newline="") as fh:
    fh.writelines(cleaned)

print("Removed %d methods:" % len(removed))
for name, a, b in removed:
    print("  - %s (lines %d-%d)" % (name, a, b))

res = subprocess.run(["php", "-l", PATH], capture_output=True, text=True)
print(res.stdout.strip())
print(res.stderr.strip())
sys.exit(0 if "No syntax errors" in res.stdout else 1)
