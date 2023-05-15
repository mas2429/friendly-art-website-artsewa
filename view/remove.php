#delete records from data base


                    <?php
					$del= "DELETE FROM register WHERE register_id='.$row[register_id].'";
						if($result=mysqli_query($link, $del)){
						if(mysqli_query($link,$del)){
							<div class="modal" tabindex="-1" role="dialog">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">Modal title</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<p>Are you Sure you want to delete?</p>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
									<button type="button" class="btn btn-primary">Save changes</button>
								</div>
								</div>
							</div>
							</div>
							}
							else{   
								echo "Error deleting records".mysqli_error($link);
							}
							mysqli_close($link);
						}
					?>