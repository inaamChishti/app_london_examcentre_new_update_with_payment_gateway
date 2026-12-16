from pathlib import Path
root=Path(r"C:\xampp\htdocs\Frobel_Exam_Hub_New_Code  London Exam Centre - app.Stripe")
files=[
 r"resources\views\student\edit.blade.php",
 r"resources\views\student\modifyApprovedStudent.blade.php",
]
for rel in files:
 p=root/rel
 s=p.read_text(encoding="utf-8")
 old="""        practicalOption.hidden = neaType !== 'Practical';
        practicalOption.disabled = neaType !== 'Practical';
"""
 if old in s:
  s=s.replace(old,"""        practicalOption.hidden = false;
        practicalOption.disabled = false;
""")
 else:
  raise RuntimeError(f"JS visibility logic not found in {rel}")
 old_attr=" {{ ($configuredNeaTypes[$index] ?? 'N/A') === 'Practical' ? '' : 'hidden disabled' }}"
 if old_attr in s: s=s.replace(old_attr,"")
 old_attr2=" {{ ($exam['nea_type'] ?? 'N/A') === 'Practical' ? '' : 'hidden disabled' }}"
 if old_attr2 in s: s=s.replace(old_attr2,"")
 s=s.replace('data-practical-option hidden disabled','data-practical-option')
 bak=p.with_suffix(p.suffix+".before_practical_always_visible.bak")
 if not bak.exists(): bak.write_text(p.read_text(encoding="utf-8"),encoding="utf-8")
 p.write_text(s,encoding="utf-8")
print("Practical option made visible in both edit pages and add-row templates.")
