import sys
import os
import json
from deepface import DeepFace

selfie_path = sys.argv[1] if len(sys.argv) > 1 else ""
folder_path = sys.argv[2] if len(sys.argv) > 2 else ""
event_id = sys.argv[3] if len(sys.argv) > 3 else ""

matched_files = []
allowed_extensions = (".jpg", ".jpeg", ".png", ".webp")

log_path = os.path.join(os.path.dirname(__file__), "face_log.txt")


def write_log(message):
    with open(log_path, "a", encoding="utf-8") as log:
        log.write(message + "\n")


try:
    write_log("========================================")
    write_log("START FACE SEARCH")
    write_log("Selfie path: " + selfie_path)
    write_log("Folder path: " + folder_path)
    write_log("Event ID: " + str(event_id))

    if not os.path.exists(selfie_path):
        write_log("ERROR: Selfie file not found")
        print(json.dumps([]))
        sys.exit()

    if not os.path.exists(folder_path):
        write_log("ERROR: Event photo folder not found")
        print(json.dumps([]))
        sys.exit()

    files = os.listdir(folder_path)

    write_log("Total files found: " + str(len(files)))
    write_log("Files: " + str(files))

    for filename in files:

        if not filename.lower().endswith(allowed_extensions):
            write_log("SKIP non image: " + filename)
            continue

        photo_path = os.path.join(folder_path, filename)

        write_log("----------------------------------------")
        write_log("Checking file: " + filename)
        write_log("Photo path: " + photo_path)

        try:
            result = DeepFace.verify(
                img1_path=selfie_path,
                img2_path=photo_path,
                model_name="VGG-Face",
                detector_backend="opencv",
                distance_metric="cosine",
                enforce_detection=False,
                align=True
            )

            verified = result.get("verified")
            distance = result.get("distance")
            threshold = result.get("threshold")

            write_log("Verified: " + str(verified))
            write_log("Distance: " + str(distance))
            write_log("Threshold: " + str(threshold))

            if distance is not None and distance <= 0.75:
                relative_path = "events/" + str(event_id) + "/photos/" + filename
                matched_files.append(relative_path)
                write_log("MATCHED: " + relative_path)
            else:
                write_log("NOT MATCHED")

        except Exception as e:
            write_log("ERROR checking " + filename + ": " + str(e))

    write_log("Matched files: " + json.dumps(matched_files))
    write_log("END FACE SEARCH")
    write_log("========================================")

    print(json.dumps(matched_files))

except Exception as e:
    write_log("FATAL ERROR: " + str(e))
    print(json.dumps([]))