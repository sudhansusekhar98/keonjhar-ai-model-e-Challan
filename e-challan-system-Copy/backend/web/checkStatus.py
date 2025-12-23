import os
import csv
import time
import datetime

def get_files_and_last_modified(folder_path):
    # Check if folder exists
    if not os.path.isdir(folder_path):
        print("Folder does not exist.")
        return
    
    # Get list of files in the folder
    files = os.listdir(folder_path)
    num_files = len(files)
    
    # Get last modified time of the folder
    folder_last_modified = os.path.getmtime(folder_path)
    
    # Convert last modified time to hh:mm format
    last_modified_time = datetime.datetime.fromtimestamp(folder_last_modified).strftime('%H:%M')
    
    return num_files, last_modified_time

def append_to_csv(folder_path, num_files, last_modified_time):
    csv_file = 'folder_info.csv'
    with open(csv_file, 'a', newline='') as csvfile:
        fieldnames = ['Folder Path', 'Number of Files', 'Last Modified Time']
        writer = csv.DictWriter(csvfile, fieldnames=fieldnames)
        
        writer.writerow({'Folder Path': folder_path, 'Number of Files': num_files, 'Last Modified Time': last_modified_time})

if __name__ == "__main__":
    folder_path = "ALPRTEMP"
    
    while True:
        num_files, last_modified_time = get_files_and_last_modified(folder_path)
        if num_files is not None:
            print(f"Number of files in the folder: {num_files}")
            print(f"Last modified time of the folder: {last_modified_time}")
            append_to_csv(folder_path, num_files, last_modified_time)
            print("Results appended to folder_info.csv")
        
        # Wait for 1 minute before checking again
        time.sleep(300)  # 1 minute in seconds
