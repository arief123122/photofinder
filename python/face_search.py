import sys
import os
import json

os.environ["TF_CPP_MIN_LOG_LEVEL"] = "3"

from deepface import DeepFace

selfie_path = sys.argv[1] if len(sys.argv) > 1 else ""
folder_path = sys.argv[2] if len(sys.argv) > 2 else ""
event_id = sys.argv[3] if len(sys.argv) > 3 else ""

matched_files = []

allowed_extensions = (".jpg", ".jpeg", ".png", ".webp")

log_path = os.path.join(os.path.dirname(__file__), "face_log.txt")

weights_path = r"C:\Users\LENOVO\.deepface\weights\vgg_face_weights.h5"


def write_log(message):
    with open(log_path, "a", encoding="utf-8") as log:
        log.write(message + "\n")


try:
    write_log("========================================")
    write_log("START FACE SEARCH - VGG FACE BALANCED")
    write_log("Selfie path: " + selfie_path)
    write_log("Folder path: " + folder_path)
    write_log("Event ID: " + str(event_id))

    if not os.path.exists(weights_path):
        write_log("ERROR: Model VGG-Face belum ada.")
        write_log("Download dan simpan ke: " + weights_path)
        print(json.dumps([]))
        sys.exit()

    if not os.path.exists(selfie_path):
        write_log("ERROR: Selfie file not found")
        print(json.dumps([]))
        sys.exit()

    if not os.path.exists(folder_path):
        write_log("ERROR: Event photo folder not found")
        print(json.dumps([]))
        sys.exit()

    files = [
        file for file in os.listdir(folder_path)
        if file.lower().endswith(allowed_extensions)
    ]

    # Batasi dulu agar proses tidak terlalu berat
    files = files[:30]

    write_log("Total image files checked: " + str(len(files)))
    write_log("Files: " + str(files))

    for filename in files:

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
                enforce_detection=True,
                align=True
            )

            verified = result.get("verified")
            distance = result.get("distance")
            threshold = result.get("threshold")

            write_log("Verified: " + str(verified))
            write_log("Distance: " + str(distance))
            write_log("Threshold: " + str(threshold))

            # Nilai seimbang:
            # 0.40 = ketat
            # 0.45 = cukup aman
            # 0.50 = agak longgar
            # 0.75 = terlalu longgar
            if distance is not None and distance <= 0.45:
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