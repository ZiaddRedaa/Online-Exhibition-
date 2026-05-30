document.addEventListener('DOMContentLoaded', () => {
    const deleteBtns = document.querySelectorAll('.delete-btn');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            if(confirm('Are you sure you want to delete this artwork? This action cannot be undone.')) {
                const row = btn.closest('tr');
                row.style.opacity = '0.5';
                row.style.textDecoration = 'line-through';
                alert('Artwork deleted successfully!');
            }
        });
    });
    const editBtns = document.querySelectorAll('.btn-success');
    editBtns.forEach(btn => {
        if(btn.textContent.trim() === 'Edit') {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const artworkId = Math.floor(Math.random() * 1000); 
                window.location.href = 'edit.php?id=' + artworkId;
            });
        }
    });
    const addBtn = document.querySelector('.btn-primary');
    if(addBtn && addBtn.textContent.includes('Add New Artwork')) {
        addBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.href = 'add.php';
        });
    }
    const extendBtns = document.querySelectorAll('.btn-extend');
    extendBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const row = btn.closest('tr');
            const endDateCell = row.querySelector('td:nth-child(4) small:last-child');
            const currentEndDate = endDateCell ? endDateCell.textContent.replace('End: ', '') : '';
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: white;
                padding: 2rem;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
                max-width: 500px;
                width: 90%;
            `;
            
            modalContent.innerHTML = `
                <h3 style="color: #2c3e50; margin-bottom: 1.5rem;">Extend Auction Time</h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Current End Date</label>
                    <input type="text" value="${currentEndDate}" readonly style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">New End Date <span style="color: red;">*</span></label>
                    <input type="datetime-local" id="newEndDate" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Quick Options</label>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button class="quick-extend" data-hours="24" style="padding: 8px 12px; border: 1px solid #3498db; background: #ecf0f1; color: #2c3e50; border-radius: 4px; cursor: pointer; font-weight: 600;">+24 Hours</button>
                        <button class="quick-extend" data-hours="48" style="padding: 8px 12px; border: 1px solid #3498db; background: #ecf0f1; color: #2c3e50; border-radius: 4px; cursor: pointer; font-weight: 600;">+48 Hours</button>
                        <button class="quick-extend" data-hours="72" style="padding: 8px 12px; border: 1px solid #3498db; background: #ecf0f1; color: #2c3e50; border-radius: 4px; cursor: pointer; font-weight: 600;">+3 Days</button>
                        <button class="quick-extend" data-hours="168" style="padding: 8px 12px; border: 1px solid #3498db; background: #ecf0f1; color: #2c3e50; border-radius: 4px; cursor: pointer; font-weight: 600;">+1 Week</button>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button id="cancelExtend" style="padding: 10px 20px; border: 1px solid #ddd; background: #e0e0e0; color: #333; border-radius: 4px; cursor: pointer; font-weight: 600;">Cancel</button>
                    <button id="confirmExtend" style="padding: 10px 20px; border: none; background: #27ae60; color: white; border-radius: 4px; cursor: pointer; font-weight: 600;">Confirm</button>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            const quickExtendBtns = modalContent.querySelectorAll('.quick-extend');
            const newEndDateInput = modalContent.querySelector('#newEndDate');
            
            quickExtendBtns.forEach(quickBtn => {
                quickBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const hours = parseInt(quickBtn.dataset.hours);
                    const now = new Date();
                    now.setHours(now.getHours() + hours);
                    const dateString = now.toISOString().slice(0, 16);
                    newEndDateInput.value = dateString;
                    quickBtn.style.background = '#3498db';
                    quickBtn.style.color = 'white';
                });
            });
            
            modalContent.querySelector('#cancelExtend').addEventListener('click', () => {
                modal.remove();
            });
            modalContent.querySelector('#confirmExtend').addEventListener('click', () => {
                const newDate = newEndDateInput.value;
                if (!newDate) {
                    alert('Please select a new end date');
                    return;
                }
                const newDateTime = new Date(newDate);
                const now = new Date();
                if (newDateTime <= now) {
                    alert('New date must be in the future');
                    return;
                }
                const dateObj = new Date(newDate);
                const formattedDate = dateObj.toLocaleString();
                endDateCell.textContent = 'End: ' + formattedDate;
                
                modal.remove();
                alert('Auction time extended successfully to: ' + formattedDate);
            });
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        });
    });
    const fileInput = document.querySelector('input[type="file"]');
    if(fileInput) {
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    console.log('Image preview ready:', event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    const headerSection = document.querySelector('.header-section');
    if(headerSection) {
        headerSection.style.display = 'flex';
        headerSection.style.justifyContent = 'space-between';
        headerSection.style.alignItems = 'center';
        headerSection.style.marginBottom = '25px';
        headerSection.style.marginTop = '20px';
    }

    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.boxShadow = '0 0 5px rgba(10, 102, 194, 0.3)';
        });
        input.addEventListener('blur', function() {
            this.style.boxShadow = 'none';
        });
    });

    console.log('Artist Dashboard loaded successfully');
});
